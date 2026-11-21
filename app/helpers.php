<?php

use App\Services\Settings;

if (! function_exists('setting')) {
    /**
     * Retrieve a website setting value by key.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, is_string($default) ? $default : null);
    }
}

if (! function_exists('payment_methods')) {
    /**
     * Retrieve the configured payment methods.
     *
     * @return array<int, array{name: string, details: string}>
     */
    function payment_methods(): array
    {
        return app(Settings::class)->paymentMethods();
    }
}

if (! function_exists('per_page')) {
    /**
     * Resolve a validated per-page pagination size from the request.
     *
     * @param  list<int>  $allowed
     */
    function per_page(int $default = 10, array $allowed = [10, 20, 50, 100]): int
    {
        $value = request()->integer('per_page', $default);

        return in_array($value, $allowed, true) ? $value : $default;
    }
}
