<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = $request->createUser();

        app(ActivityLogger::class)->log($user, 'registered', "New applicant account created for {$user->email}.");

        // Email verification is sent when mail services are configured.
        $user->sendEmailVerificationNotification();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('applicant.dashboard')
            ->with('success', 'Welcome to TechTalk! Your account has been created successfully.');
    }
}
