<?php

namespace App\Http\Middleware;

use App\Services\LoginOtpService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLoginOtpVerified
{
    public function __construct(
        private LoginOtpService $loginOtpService,
    ) {}

    /**
     * Block authenticated areas while a login OTP challenge is still pending.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->loginOtpService->isEnabled()) {
            $this->loginOtpService->clear($request);

            return $next($request);
        }

        if ($this->loginOtpService->hasPendingChallenge($request)) {
            return redirect()->route('login.otp.show');
        }

        return $next($request);
    }
}
