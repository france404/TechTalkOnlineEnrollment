<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    /**
     * Show the email verification notice page.
     */
    public function notice(Request $request): View
    {
        return view('auth.verify-email', ['user' => $request->user()]);
    }

    /**
     * Verify an email address using a signed verification link.
     */
    public function verify(Request $request, int $id, string $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403, 'This email verification link is invalid.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();

            event(new Verified($user));

            app(ActivityLogger::class)->log(
                $user,
                'email_verified',
                "Email address {$user->email} verified."
            );
        }

        return redirect()
            ->route($user->isAdmin() ? 'admin.dashboard' : 'applicant.dashboard')
            ->with('success', 'Your email address has been verified. Welcome to TechTalk!');
    }

    /**
     * Resend the verification email to the current user.
     */
    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()
                ->route($user->isAdmin() ? 'admin.dashboard' : 'applicant.dashboard')
                ->with('info', 'Your email address is already verified.');
        }

        $user->sendEmailVerificationNotification();

        return redirect()
            ->route('verification.notice')
            ->with('success', 'A fresh verification link has been sent to your email address.');
    }
}
