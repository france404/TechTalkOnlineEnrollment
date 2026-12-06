<?php

namespace App\Support;

use App\Models\Payment;
use Illuminate\Support\Facades\Cache;

class SidebarBadges
{
    public const PENDING_PAYMENTS_CACHE_KEY = 'techtalk.pending-payments-count';

    public const CACHE_TTL_SECONDS = 30;

    public static function unreadNotificationsKey(int $userId): string
    {
        return "techtalk.unread-notifications.{$userId}";
    }

    public static function unreadCount(int $userId): int
    {
        return (int) Cache::memo()->remember(
            self::unreadNotificationsKey($userId),
            self::CACHE_TTL_SECONDS,
            fn (): int => (int) auth()->user()?->unreadNotifications()->count(),
        );
    }

    public static function pendingPaymentsCount(): int
    {
        return (int) Cache::memo()->remember(
            self::PENDING_PAYMENTS_CACHE_KEY,
            self::CACHE_TTL_SECONDS,
            fn (): int => Payment::pending()->count(),
        );
    }

    public static function forgetUnreadCount(int $userId): void
    {
        Cache::forget(self::unreadNotificationsKey($userId));
    }

    public static function forgetPendingPaymentsCount(): void
    {
        Cache::forget(self::PENDING_PAYMENTS_CACHE_KEY);
    }
}
