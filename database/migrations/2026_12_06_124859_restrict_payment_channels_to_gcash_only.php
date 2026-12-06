<?php

use App\Models\Payment;
use App\Models\PaymentChannel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('payment_channels')) {
            $gcashDetails = PaymentChannel::query()
                ->where('code', PaymentChannel::codeFromName(Payment::METHOD_GCASH))
                ->value('details');

            PaymentChannel::query()->updateOrCreate(
                ['code' => PaymentChannel::codeFromName(Payment::METHOD_GCASH)],
                [
                    'name' => Payment::METHOD_GCASH,
                    'details' => $gcashDetails ?: '0917-123-4567 · TechTalk Training Center',
                    'sort_order' => 1,
                    'is_active' => true,
                ]
            );

            PaymentChannel::query()
                ->where('code', '!=', PaymentChannel::codeFromName(Payment::METHOD_GCASH))
                ->update(['is_active' => false]);
        }

        if (Schema::hasTable('system_settings')) {
            $payload = json_encode([
                [
                    'name' => Payment::METHOD_GCASH,
                    'details' => '0917-123-4567 · TechTalk Training Center',
                ],
            ]);

            DB::table('system_settings')->updateOrInsert(
                ['key' => 'payment_methods'],
                [
                    'value' => $payload,
                    'type' => 'json',
                    'group' => 'general',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            DB::table('system_settings')->updateOrInsert(
                ['key' => 'payment_instructions'],
                [
                    'value' => "Send your minimum down payment of PHP 5,000 (or the full training fee) via GCash to the official TechTalk account below. Use your full name as the reference, then upload your proof of payment. Payments are verified by the TechTalk admissions team within 1-2 business days.\n\nIMPORTANT: TechTalk will NEVER ask for your payment through unofficial channels. Always secure an official acknowledgment receipt.",
                    'type' => 'string',
                    'group' => 'general',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        Cache::forget('techtalk.settings');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left blank: restoring removed payment channels is not safe.
    }
};
