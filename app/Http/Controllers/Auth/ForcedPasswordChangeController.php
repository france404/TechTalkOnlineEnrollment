<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForcedPasswordChangeRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ForcedPasswordChangeController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user === null || ! $user->mustChangePassword()) {
            return redirect()->route($user?->isAdmin() ? 'admin.dashboard' : 'applicant.dashboard');
        }

        return view('auth.forced-password');
    }

    public function update(ForcedPasswordChangeRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => $request->string('password'),
            'must_change_password' => false,
        ]);

        app(ActivityLogger::class)->log($user, 'password_changed', "Forced password change completed for {$user->email}.");

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Your password has been updated. Welcome back.');
        }

        return redirect()->intended(route('applicant.dashboard'))
            ->with('success', 'Your password has been updated. Welcome to TechTalk.');
    }
}
