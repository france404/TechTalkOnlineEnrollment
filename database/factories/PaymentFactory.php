<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'enrollment_id' => Enrollment::factory(),
            'reference_number' => 'PAY-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'payment_method' => fake()->randomElement(['GCash', 'Maya', 'BDO', 'BPI']),
            'payer_name' => fake()->name(),
            'payer_reference' => fake()->optional()->numerify('############'),
            'amount' => 15000.00,
            'status' => Payment::STATUS_PENDING_VERIFICATION,
            'remarks' => null,
        ];
    }

    public function pendingVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Payment::STATUS_PENDING_VERIFICATION,
        ]);
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Payment::STATUS_VERIFIED,
            'verified_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Payment::STATUS_REJECTED,
            'verified_at' => now(),
            'remarks' => 'Mock rejection for testing.',
        ]);
    }
}
