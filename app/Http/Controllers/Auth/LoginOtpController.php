<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyLoginOtpRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\LoginOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginOtpController extends Controller
{
    public function __construct(
        private LoginOtpService $loginOtpService,
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if ($user === null) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your login session expired. Please sign in again.']);
        }

        return view('auth.login-otp', [
            'maskedEmail' => $this->loginOtpService->maskedEmail($user),
        ]);
    }

    public function verify(VerifyLoginOtpRequest $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if ($user === null) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your login session expired. Please sign in again.']);
        }

        if ($this->loginOtpService->isExpired($request)) {
            return back()->withErrors([
                'otp' => 'This verification code has expired. Please request a new one.',
            ]);
        }

        if (! $this->loginOtpService->matches($request, (string) $request->validated('otp'))) {
            return back()->withErrors([
                'otp' => 'The verification code is incorrect.',
            ]);
        }

        $remember = $this->loginOtpService->shouldRemember($request);
        $this->loginOtpService->clear($request);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        app(ActivityLogger::class)->log($user, 'login', "User {$user->email} signed in.");

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('applicant.dashboard'));
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if ($user === null) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your login session expired. Please sign in again.']);
        }

        $this->loginOtpService->issue($request, $user);

        $status = $this->loginOtpService->deliversCodeInLog($user)
            ? 'A new verification code was written to storage/logs/laravel.log.'
            : 'A new verification code was sent to your email.';

        return back()->with('status', $status);
    }

    private function pendingUser(Request $request): ?User
    {
        $userId = $this->loginOtpService->pendingUserId($request);

        if ($userId === null) {
            return null;
        }

        return User::query()->find($userId);
    }
}
