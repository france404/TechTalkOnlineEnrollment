<?php

namespace Database\Factories;

use App\Models\CertificateBatch;
use App\Models\TrainingBatch;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CertificateBatch>
 */
class CertificateBatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'training_batch_id' => TrainingBatch::factory(),
            'created_by' => User::factory()->admin(),
            'status' => CertificateBatch::STATUS_DRAFT,
        ];
    }

    public function generated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CertificateBatch::STATUS_GENERATED,
        ]);
    }

    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CertificateBatch::STATUS_SENT,
        ]);
    }
}
