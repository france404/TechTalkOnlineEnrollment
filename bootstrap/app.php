<?php

use App\Http\Middleware\EnsureLoginOtpVerified;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsurePendingLoginOtp;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\UseCurrentTunnelUrl;
use App\Services\LoginOtpService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Honour X-Forwarded-* from Cloudflare Tunnel so asset/route URLs stay HTTPS.
        $middleware->trustProxies(at: '*');

        $middleware->web(prepend: [
            UseCurrentTunnelUrl::class,
        ]);

        $middleware->alias([
            'role' => EnsureRole::class,
            'otp.verified' => EnsureLoginOtpVerified::class,
            'otp.pending' => EnsurePendingLoginOtp::class,
            'password.changed' => EnsurePasswordChanged::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request): string {
            $loginOtp = app(LoginOtpService::class);

            if (
                $loginOtp->isEnabled()
                && $request->hasSession()
                && $loginOtp->hasPendingChallenge($request)
            ) {
                return route('login.otp.show');
            }

            return route('login');
        });

        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();

            if ($user?->isAdmin()) {
                return route('admin.dashboard');
            }

            return route('applicant.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
