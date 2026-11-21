<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Services\Settings;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Seeds website settings with production-ready defaults.
     */
    public function run(): void
    {
        $settings = app(Settings::class);

        foreach ($settings->seedValues() as $key => $meta) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $meta['value'], 'type' => $meta['type'], 'group' => 'general']
            );
        }
    }
}
