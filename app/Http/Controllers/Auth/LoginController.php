<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\LoginCaptcha;
use App\Services\LoginOtpService;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(
        private LoginCaptcha $loginCaptcha,
        private LoginOtpService $loginOtpService,
    ) {}

    public function show(): View
    {
        $this->ensureDefaultAdminExists();

        $operands = $this->loginCaptcha->regenerate(request());

        return view('auth.login', [
            'captchaA' => $operands['a'],
            'captchaB' => $operands['b'],
        ]);
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $this->ensureDefaultAdminExists();

        $credentials = $request->credentials();
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember && ! $this->loginOtpService->isEnabled())) {
            $this->loginCaptcha->forget($request);
            $this->loginCaptcha->regenerate($request);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'These credentials do not match our records.']);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();
            $this->loginCaptcha->forget($request);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the administrator.']);
        }

        $this->loginCaptcha->forget($request);

        if (! $this->loginOtpService->isEnabled() || $this->loginOtpService->shouldBypass($user)) {
            $request->session()->regenerate();

            app(ActivityLogger::class)->log($user, 'login', "User {$user->email} signed in.");

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('applicant.dashboard'));
        }

        Auth::logout();
        $request->session()->regenerate();
        $this->loginOtpService->start($request, $user, $remember);

        $status = $this->loginOtpService->deliversCodeInLog($user)
            ? 'Local dev login: the verification code was written to storage/logs/laravel.log.'
            : 'We sent a verification code to your email.';

        return redirect()->route('login.otp.show')
            ->with('status', $status);
    }

    /**
     * Keep the seeded default admin available on local/tunnel after DB wipes.
     */
    private function ensureDefaultAdminExists(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $admin = User::query()->where('email', AdminUserSeeder::EMAIL)->first();

        if ($admin !== null && $admin->isAdmin() && $admin->isActive()) {
            return;
        }

        (new AdminUserSeeder)->run();
    }

    public function logout(): RedirectResponse
    {
        $user = Auth::user();

        if ($user !== null) {
            app(ActivityLogger::class)->log($user, 'logout', "User {$user->email} signed out.");
        }

        Auth::guard('web')->logout();

        $this->loginOtpService->clear(request());

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
