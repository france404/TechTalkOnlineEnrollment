<?php

namespace Database\Factories;

use App\Models\TrainingProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TrainingProgram>
 */
class TrainingProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => ucfirst($title),
            'slug' => Str::slug($title),
            'subtitle' => 'Apple & Android Masterclass · Board Level Repair Training',
            'description' => 'A complete, hands-on professional training program covering Apple and Android mobile phone repair, from basic diagnostics to advanced board-level repair techniques.',
            'duration' => '5 Days Seminar',
            'fee' => 20000.00,
            'early_bird_fee' => 15000.00,
            'max_slots' => 30,
            'early_bird_slots' => 10,
            'enrollment_deadline' => now()->addMonths(2)->toDateString(),
            'early_bird_deadline' => now()->addWeeks(3)->toDateString(),
            'is_enrollment_open' => true,
            'is_featured' => false,
            'is_active' => true,
            'hero_badge' => 'CERTIFIED TRAINING PROGRAM',
        ];
    }

    /**
     * Program that is no longer accepting enrollments.
     */
    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_enrollment_open' => false,
        ]);
    }

    /**
     * Program hidden from the public site and rejected by slot validation.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Program whose enrollment deadline has already passed.
     */
    public function deadlinePassed(): static
    {
        return $this->state(fn (array $attributes) => [
            'enrollment_deadline' => now()->subWeek()->toDateString(),
        ]);
    }

    /**
     * Program whose early bird deadline has already passed.
     */
    public function earlyBirdPassed(): static
    {
        return $this->state(fn (array $attributes) => [
            'early_bird_deadline' => now()->subWeek()->toDateString(),
        ]);
    }

    /**
     * Program with no remaining regular slots.
     */
    public function full(): static
    {
        return $this->state(fn (array $attributes) => [
            'max_slots' => 0,
        ]);
    }

    /**
     * Program with no remaining early bird slots.
     */
    public function earlyBirdSoldOut(): static
    {
        return $this->state(fn (array $attributes) => [
            'early_bird_slots' => 0,
        ]);
    }

    /**
     * Program featured on the public homepage.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
