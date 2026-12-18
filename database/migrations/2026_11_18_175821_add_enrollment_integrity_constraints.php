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
            $table->unique(['enrollment_id', 'requirement_type'], 'enrollment_requirements_enrollment_type_unique');
        });

        Schema::table('course_modules', function (Blueprint $table) {
            $table->unique(['training_program_id', 'title'], 'course_modules_program_title_unique');
        });

        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement("
                ALTER TABLE enrollments
                ADD COLUMN active_enrollment_key VARCHAR(64)
                    GENERATED ALWAYS AS (
                        CASE
                            WHEN status NOT IN ('cancelled', 'rejected')
                            THEN user_id::text || '-' || training_program_id::text
                            ELSE NULL
                        END
                    ) STORED
            ");
            DB::statement('CREATE UNIQUE INDEX enrollments_active_enrollment_key_unique ON enrollments (active_enrollment_key)');

            return;
        }

        // MySQL equivalent of a partial unique index: generated column is NULL for
        // cancelled/rejected enrollments so multiple inactive rows are allowed.
        DB::statement("
            ALTER TABLE enrollments
            ADD COLUMN active_enrollment_key VARCHAR(64)
                GENERATED ALWAYS AS (
                    IF(
                        status NOT IN ('cancelled', 'rejected'),
                        CONCAT(user_id, '-', training_program_id),
                        NULL
                    )
                ) STORED,
            ADD UNIQUE KEY enrollments_active_enrollment_key_unique (active_enrollment_key)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS enrollments_active_enrollment_key_unique');
            DB::statement('ALTER TABLE enrollments DROP COLUMN IF EXISTS active_enrollment_key');
        } else {
            DB::statement('ALTER TABLE enrollments DROP INDEX enrollments_active_enrollment_key_unique, DROP COLUMN active_enrollment_key');
        }

        Schema::table('course_modules', function (Blueprint $table) {
            $table->dropUnique('course_modules_program_title_unique');
        });

        Schema::table('enrollment_requirements', function (Blueprint $table) {
            $table->dropUnique('enrollment_requirements_enrollment_type_unique');
        });
    }
};
