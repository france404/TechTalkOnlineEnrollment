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
     * Keep generated login and mail links on the live Cloudflare tunnel host.
     *
     * Quick tunnels change hostname often. A stale APP_URL would send the
     * admin session cookie and OTP redirects to a host the browser is not using.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        if (str_ends_with($host, '.trycloudflare.com')) {
            $root = 'https://'.$host;

            URL::forceRootUrl($root);
            URL::forceScheme('https');
            config([
                'app.url' => $root,
                'session.secure' => true,
                'filesystems.disks.public.url' => $root.'/storage',
            ]);

            // Drop a disk built from the old APP_URL so avatars and uploads
            // are served from the tunnel the browser is actually using.
            // Feature tests fake this disk; forgetting it would make later
            // Storage calls hit the real public disk.
            if (! app()->runningUnitTests()) {
                Storage::forgetDisk('public');
            }
        }

        return $next($request);
    }
}
