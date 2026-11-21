<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SystemSettingsSeeder::class,
            PaymentChannelSeeder::class,
            TrainingProgramSeeder::class,
            AnnouncementSeeder::class,
            AchievementSeeder::class,
        ]);
    }
}
