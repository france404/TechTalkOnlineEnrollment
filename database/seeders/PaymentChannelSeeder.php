<?php

namespace Database\Seeders;

use App\Models\PaymentChannel;
use App\Services\Settings;
use Illuminate\Database\Seeder;

class PaymentChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = app(Settings::class)->paymentMethods();

        if ($methods === []) {
            $methods = [
                ['name' => 'GCash', 'details' => '0917-123-4567 · TechTalk Training Center'],
                ['name' => 'Maya', 'details' => '0917-123-4567 · TechTalk Training Center'],
                ['name' => 'Bank Transfer (BDO)', 'details' => 'Account Name: TechTalk Training Center · 0012-3456-7890'],
                ['name' => 'Bank Transfer (BPI)', 'details' => 'Account Name: TechTalk Training Center · 1234-5678-90'],
            ];
        }

        foreach (array_values($methods) as $index => $method) {
            $name = is_array($method) ? (string) ($method['name'] ?? 'Channel') : (string) $method;
            $details = is_array($method) ? ($method['details'] ?? null) : null;

            PaymentChannel::query()->updateOrCreate(
                ['code' => PaymentChannel::codeFromName($name)],
                [
                    'name' => $name,
                    'details' => $details,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
