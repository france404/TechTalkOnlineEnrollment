<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enrollment_requirements', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'original_filename', 'mime_type', 'file_size']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['proof_path', 'proof_original_name', 'proof_mime_type', 'proof_size']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollment_requirements', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('uploaded_file_id');
            $table->string('original_filename')->nullable()->after('file_path');
            $table->string('mime_type', 120)->nullable()->after('original_filename');
            $table->unsignedBigInteger('file_size')->default(0)->after('mime_type');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_path')->nullable()->after('uploaded_file_id');
            $table->string('proof_original_name')->nullable()->after('proof_path');
            $table->string('proof_mime_type', 120)->nullable()->after('proof_original_name');
            $table->unsignedBigInteger('proof_size')->default(0)->after('proof_mime_type');
        });
    }
};
