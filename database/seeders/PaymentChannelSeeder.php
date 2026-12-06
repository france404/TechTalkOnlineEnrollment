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
            ];
        }

        $keptCodes = [];

        foreach (array_values($methods) as $index => $method) {
            $name = is_array($method) ? (string) ($method['name'] ?? 'Channel') : (string) $method;
            $details = is_array($method) ? ($method['details'] ?? null) : null;
            $code = PaymentChannel::codeFromName($name);
            $keptCodes[] = $code;

            PaymentChannel::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'details' => $details,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        if ($keptCodes !== []) {
            PaymentChannel::query()
                ->whereNotIn('code', $keptCodes)
                ->update(['is_active' => false]);
        }
    }
}
