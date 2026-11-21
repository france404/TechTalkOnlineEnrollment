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
        Schema::table('enrollment_requirements', function (Blueprint $table) {
            $table->foreignId('uploaded_file_id')->nullable()->after('requirement_type')->constrained('uploaded_files')->nullOnDelete();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('uploaded_file_id')->nullable()->after('status')->constrained('uploaded_files')->nullOnDelete();
        });

        $requirements = DB::table('enrollment_requirements')->whereNotNull('file_path')->get();

        foreach ($requirements as $requirement) {
            $fileId = DB::table('uploaded_files')->insertGetId([
                'disk' => 'local',
                'path' => $requirement->file_path,
                'original_filename' => $requirement->original_filename,
                'mime_type' => $requirement->mime_type,
                'size' => $requirement->file_size ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('enrollment_requirements')
                ->where('id', $requirement->id)
                ->update(['uploaded_file_id' => $fileId]);
        }

        $payments = DB::table('payments')->whereNotNull('proof_path')->get();

        foreach ($payments as $payment) {
            $fileId = DB::table('uploaded_files')->insertGetId([
                'disk' => 'local',
                'path' => $payment->proof_path,
                'original_filename' => $payment->proof_original_name ?? 'payment-proof',
                'mime_type' => $payment->proof_mime_type,
                'size' => $payment->proof_size ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('payments')
                ->where('id', $payment->id)
                ->update(['uploaded_file_id' => $fileId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('uploaded_file_id');
        });

        Schema::table('enrollment_requirements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('uploaded_file_id');
        });
    }
};
