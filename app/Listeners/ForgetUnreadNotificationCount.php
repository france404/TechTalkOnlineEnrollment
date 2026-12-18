<?php

namespace App\Listeners;

use App\Models\User;
use App\Support\SidebarBadges;
use Illuminate\Notifications\Events\NotificationSent;

class ForgetUnreadNotificationCount
{
    public function handle(NotificationSent $event): void
    {
        if ($event->channel !== 'database') {
            return;
        }

        if (! $event->notifiable instanceof User) {
            return;
        }

        SidebarBadges::forgetUnreadCount($event->notifiable->id);
    }
}
