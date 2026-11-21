<?php

namespace Database\Factories;

use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingBatch>
 */
class TrainingBatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addMonth()->startOfDay();

        return [
            'training_program_id' => TrainingProgram::factory(),
            'name' => 'Batch '.strtoupper(fake()->randomLetter()).' — '.$start->addMonth()->format('F Y'),
            'code' => strtoupper(fake()->unique()->bothify('BATCH-??####')),
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays(4)->toDateString(),
            'schedule' => '9:00 AM – 5:00 PM daily',
            'venue' => 'TechTalk Training Center, Quezon City',
            'capacity' => 30,
            'status' => TrainingBatch::STATUS_UPCOMING,
            'is_accepting_enrollments' => true,
        ];
    }

    /**
     * Batch that is currently running.
     */
    public function ongoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TrainingBatch::STATUS_ONGOING,
        ]);
    }

    /**
     * Batch that has finished.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TrainingBatch::STATUS_COMPLETED,
        ]);
    }

    /**
     * Batch that was cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TrainingBatch::STATUS_CANCELLED,
        ]);
    }

    /**
     * Batch not accepting new enrollments.
     */
    public function notAccepting(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_accepting_enrollments' => false,
        ]);
    }

    /**
     * Batch with no remaining capacity.
     */
    public function full(): static
    {
        return $this->state(fn (array $attributes) => [
            'capacity' => 0,
        ]);
    }
}
