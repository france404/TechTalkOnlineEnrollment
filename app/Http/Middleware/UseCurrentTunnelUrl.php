<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class UseCurrentTunnelUrl
{
    /**
     * Keep generated links on the host the browser is actually using.
     *
     * APP_URL is often localhost while the session cookie belongs to
     * 127.0.0.1 or a Cloudflare tunnel host. Absolute route() redirects
     * would then drop the session and look like a logout.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $root = $request->getSchemeAndHttpHost();

        URL::forceRootUrl($root);
        URL::forceScheme($request->getScheme());
        config([
            'app.url' => $root,
            'filesystems.disks.public.url' => $root.'/storage',
        ]);

        if ($request->isSecure() || str_ends_with($request->getHost(), '.trycloudflare.com')) {
            config(['session.secure' => true]);
        }

        // Drop a disk built from the old APP_URL so avatars and uploads
        // are served from the host the browser is actually using.
        // Feature tests fake this disk; forgetting it would make later
        // Storage calls hit the real public disk.
        if (! app()->runningUnitTests()) {
            Storage::forgetDisk('public');
        }

        return $next($request);
    }
}
