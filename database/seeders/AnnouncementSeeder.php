<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Seeds a welcome announcement.
     */
    public function run(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        if ($admin === null) {
            return;
        }

        Announcement::updateOrCreate(
            ['slug' => 'welcome-to-techtalk-online-enrollment'],
            [
                'user_id' => $admin->id,
                'title' => 'Welcome to the TechTalk Online Enrollment System',
                'content' => "We are excited to launch the official TechTalk Online Enrollment System.\n\nRegister for an account, complete the online enrollment wizard, and secure your slot in the Mobile Phone Repair Expert training program — featuring the Apple & Android Masterclass and Board Level Repair Training.\n\nEarly bird rates are available for a limited number of slots per batch.",
                'is_published' => true,
                'published_at' => now(),
            ]
        );
    }
}
