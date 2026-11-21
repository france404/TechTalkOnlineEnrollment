<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request. Allows a single role or a pipe-separated list.
     *
     * @param  string  $roles  e.g. "admin" or "admin|staff"
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        $allowed = explode('|', $roles);

        if (! in_array($user->role, $allowed, true)) {
            // Send signed-in users back to their own area with a helpful
            // message instead of a raw 403 error page.
            return redirect()
                ->to($user->isAdmin() ? route('admin.dashboard') : route('applicant.dashboard'))
                ->with('error', 'You are not authorized to access that area. You have been returned to your dashboard.');
        }

        return $next($request);
    }
}
