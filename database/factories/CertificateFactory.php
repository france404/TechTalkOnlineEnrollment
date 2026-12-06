<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'certificate_batch_id' => CertificateBatch::factory(),
            'enrollment_id' => Enrollment::factory()->approved(),
            'user_id' => User::factory(),
            'recipient_name' => strtoupper(fake()->name()),
            'certificate_number' => 'TT-CERT-'.strtoupper(fake()->unique()->bothify('????-####')),
            'file_path' => null,
            'status' => Certificate::STATUS_PENDING,
            'sent_at' => null,
            'released_at' => null,
        ];
    }

    public function generated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Certificate::STATUS_GENERATED,
            'file_path' => 'certificates/'.$attributes['certificate_batch_id'].'/sample.png',
        ]);
    }

    public function released(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Certificate::STATUS_RELEASED,
            'file_path' => 'certificates/'.$attributes['certificate_batch_id'].'/sample.png',
            'sent_at' => now(),
            'released_at' => now(),
        ]);
    }
}
