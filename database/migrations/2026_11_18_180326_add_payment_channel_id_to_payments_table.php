<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('payment_channel_id')
                ->nullable()
                ->after('payment_method')
                ->constrained('payment_channels')
                ->nullOnDelete();
        });

        $payments = DB::table('payments')->whereNotNull('payment_method')->get(['id', 'payment_method']);

        foreach ($payments as $payment) {
            $code = Str::slug((string) $payment->payment_method);
            $channelId = DB::table('payment_channels')->where('code', $code)->value('id');

            if ($channelId === null) {
                $channelId = DB::table('payment_channels')->insertGetId([
                    'code' => $code !== '' ? $code : 'channel-'.$payment->id,
                    'name' => (string) $payment->payment_method,
                    'details' => null,
                    'sort_order' => 100,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('payments')->where('id', $payment->id)->update([
                'payment_channel_id' => $channelId,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_channel_id');
        });
    }
};
