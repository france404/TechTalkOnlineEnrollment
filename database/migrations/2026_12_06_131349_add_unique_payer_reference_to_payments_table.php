<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('payments') || ! Schema::hasColumn('payments', 'payer_reference')) {
            return;
        }

        $payments = DB::table('payments')
            ->whereNotNull('payer_reference')
            ->orderBy('id')
            ->get(['id', 'payer_reference']);

        $seen = [];

        foreach ($payments as $payment) {
            $normalized = strtoupper(preg_replace('/[^A-Z0-9]/i', '', (string) $payment->payer_reference) ?? '');

            if ($normalized === '') {
                DB::table('payments')->where('id', $payment->id)->update(['payer_reference' => null]);

                continue;
            }

            if (isset($seen[$normalized])) {
                $normalized = $normalized.'DUP'.$payment->id;
            } else {
                $seen[$normalized] = true;
            }

            DB::table('payments')->where('id', $payment->id)->update([
                'payer_reference' => $normalized,
            ]);
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->unique('payer_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('payments') || ! Schema::hasColumn('payments', 'payer_reference')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['payer_reference']);
        });
    }
};
