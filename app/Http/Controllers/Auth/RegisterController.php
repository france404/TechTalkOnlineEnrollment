<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Notifications\TemporaryPasswordNotification;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        [$user, $temporaryPassword] = $request->createUserWithTemporaryPassword();

        app(ActivityLogger::class)->log($user, 'registered', "New applicant account created for {$user->email}.");

        $user->notify(new TemporaryPasswordNotification($temporaryPassword));
        $user->sendEmailVerificationNotification();

        return redirect()->route('login')
            ->with('status', 'Account created. Check your email for a temporary password, then sign in to set your own password.');
    }
}
