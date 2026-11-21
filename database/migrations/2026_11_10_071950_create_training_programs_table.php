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
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('duration')->default('5 Days Seminar');
            $table->decimal('fee', 10, 2)->default(20000.00);
            $table->decimal('early_bird_fee', 10, 2)->default(15000.00);
            $table->unsignedInteger('max_slots')->default(30);
            $table->unsignedInteger('early_bird_slots')->default(10);
            $table->date('enrollment_deadline')->nullable();
            $table->date('early_bird_deadline')->nullable();
            $table->boolean('is_enrollment_open')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('image_path')->nullable();
            $table->string('hero_badge')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_programs');
    }
};
