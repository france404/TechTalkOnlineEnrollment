<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\LoginOtpNotification;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginOtpService
{
    public const SESSION_USER_ID = 'pending_2fa_user_id';

    public const SESSION_REMEMBER = 'pending_2fa_remember';

    public const SESSION_HASH = 'pending_2fa_otp_hash';

    public const SESSION_EXPIRES = 'pending_2fa_otp_expires_at';

    public const EXPIRY_MINUTES = 10;

    /**
     * Whether email OTP is required after password login.
     */
    public function isEnabled(): bool
    {
        return (bool) config('auth.login_otp_enabled', true);
    }

    /**
     * Local default admin skips OTP so the seeded account stays usable
     * when the shared noreply inbox / mail log is hard to reach.
     */
    public function shouldBypass(User $user): bool
    {
        return app()->environment('local')
            && strcasecmp($user->email, AdminUserSeeder::EMAIL) === 0;
    }

    /**
     * Start a pending login challenge and email a fresh OTP.
     */
    public function start(Request $request, User $user, bool $remember): void
    {
        $request->session()->put(self::SESSION_USER_ID, $user->id);
        $request->session()->put(self::SESSION_REMEMBER, $remember);

        $this->issue($request, $user);
    }

    /**
     * Generate, store, and send a new OTP for the pending login user.
     */
    public function issue(Request $request, User $user): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        $otp = (string) random_int(100000, 999999);

        $request->session()->put(self::SESSION_HASH, Hash::make($otp));
        $request->session()->put(
            self::SESSION_EXPIRES,
            now()->addMinutes(self::EXPIRY_MINUTES)->getTimestamp(),
        );

        if ($this->deliversCodeInLog($user)) {
            Log::info('Dev tunnel login code for '.$user->email.': '.$otp);

            return;
        }

        $user->notify(new LoginOtpNotification($otp, self::EXPIRY_MINUTES));
    }

    /**
     * On local/tunnel, keep the default admin OTP in the Laravel log
     * so login still works when the shared noreply inbox is unavailable.
     */
    public function deliversCodeInLog(User $user): bool
    {
        return app()->environment('local')
            && strcasecmp($user->email, AdminUserSeeder::EMAIL) === 0;
    }

    public function hasPendingChallenge(Request $request): bool
    {
        return $request->session()->has(self::SESSION_USER_ID);
    }

    public function pendingUserId(Request $request): ?int
    {
        $userId = $request->session()->get(self::SESSION_USER_ID);

        return is_numeric($userId) ? (int) $userId : null;
    }

    public function shouldRemember(Request $request): bool
    {
        return (bool) $request->session()->get(self::SESSION_REMEMBER, false);
    }

    public function isExpired(Request $request): bool
    {
        $expiresAt = $request->session()->get(self::SESSION_EXPIRES);

        if (! is_numeric($expiresAt)) {
            return true;
        }

        return now()->getTimestamp() > (int) $expiresAt;
    }

    public function matches(Request $request, string $otp): bool
    {
        $hash = $request->session()->get(self::SESSION_HASH);

        if (! is_string($hash) || $hash === '') {
            return false;
        }

        if ($this->isExpired($request)) {
            return false;
        }

        return Hash::check($otp, $hash);
    }

    public function clear(Request $request): void
    {
        $request->session()->forget([
            self::SESSION_USER_ID,
            self::SESSION_REMEMBER,
            self::SESSION_HASH,
            self::SESSION_EXPIRES,
        ]);
    }

    public function maskedEmail(User $user): string
    {
        $email = $user->email;
        $atPosition = strpos($email, '@');

        if ($atPosition === false || $atPosition < 1) {
            return '***';
        }

        $local = substr($email, 0, $atPosition);
        $domain = substr($email, $atPosition);
        $visible = substr($local, 0, 1);

        return $visible.str_repeat('*', max(strlen($local) - 1, 2)).$domain;
    }
}
