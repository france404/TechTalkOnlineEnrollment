<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Block portal access until a temporary password has been replaced.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $user->mustChangePassword()) {
            return redirect()->route('password.forced')
                ->with('status', 'Please set a new password before continuing.');
        }

        return $next($request);
    }
}
