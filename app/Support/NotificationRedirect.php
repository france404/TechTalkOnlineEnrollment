<?php

namespace App\Support;

class NotificationRedirect
{
    /**
     * Keep in-app notification clicks on the host the user is already using.
     *
     * Stored notification URLs are often absolute APP_URL links. Redirecting to
     * a different host drops the session cookie and sends the user to login.
     */
    public static function to(?string $url, string $fallback): string
    {
        return self::path($url) ?? self::path($fallback) ?? '/';
    }

    /**
     * Reduce an absolute or relative URL to an internal path.
     */
    public static function path(?string $url): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $parts = parse_url($url);

        if (! is_array($parts) || ! isset($parts['path']) || $parts['path'] === '') {
            return null;
        }

        if (isset($parts['scheme']) && ! in_array($parts['scheme'], ['http', 'https'], true)) {
            return null;
        }

        $path = $parts['path'];

        if (isset($parts['query']) && $parts['query'] !== '') {
            $path .= '?'.$parts['query'];
        }

        return str_starts_with($path, '/') ? $path : '/'.$path;
    }
}
