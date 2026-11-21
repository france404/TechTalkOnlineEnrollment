<?php

namespace App\Http\Middleware;

use App\Services\LoginOtpService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePendingLoginOtp
{
    public function __construct(
        private LoginOtpService $loginOtpService,
    ) {}

    /**
     * Allow OTP challenge routes only when a pending login exists.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->loginOtpService->isEnabled()) {
            $this->loginOtpService->clear($request);

            return redirect()->route('login');
        }

        if (! $this->loginOtpService->hasPendingChallenge($request)) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Your login session expired. Please sign in again.']);
        }

        return $next($request);
    }
}
