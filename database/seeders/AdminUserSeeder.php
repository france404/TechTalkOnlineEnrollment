<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public const EMAIL = 'noreply.techtalkgadgetsrepair@gmail.com';

    public const PASSWORD = 'Admin@2026';

    /**
     * Creates the primary administrator account used on local and tunnel.
     */
    public function run(): void
    {
        User::query()
            ->whereIn('email', [
                'admin@techtalk.com',
                'dev.admin@techtalk.local',
            ])
            ->update(['email' => self::EMAIL]);

        User::updateOrCreate(
            ['email' => self::EMAIL],
            [
                'first_name' => 'TechTalk',
                'last_name' => 'Administrator',
                'email' => self::EMAIL,
                'contact_number' => '+63 917 000 0000',
                'password' => self::PASSWORD,
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'email_verified_at' => now(),
            ]
        );
    }
}
