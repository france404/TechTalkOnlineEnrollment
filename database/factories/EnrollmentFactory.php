<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'training_program_id' => TrainingProgram::factory(),
            'training_batch_id' => null,
            'reference_number' => 'TT-'.now()->format('Ymd').'-'.strtoupper(fake()->unique()->lexify('??????')),
            'enrollment_type' => fake()->randomElement(Enrollment::ENROLLMENT_TYPES),
            'status' => Enrollment::STATUS_PENDING,
            'payment_status' => Enrollment::PAYMENT_UNPAID,
            'fee_amount' => 15000.00,
            'terms_accepted_at' => now(),
            'submitted_at' => now(),
        ];
    }

    /**
     * Early bird application.
     */
    public function earlyBird(): static
    {
        return $this->state(fn (array $attributes) => [
            'enrollment_type' => Enrollment::TYPE_EARLY_BIRD,
        ]);
    }

    /**
     * Regular application.
     */
    public function regular(): static
    {
        return $this->state(fn (array $attributes) => [
            'enrollment_type' => Enrollment::TYPE_REGULAR,
        ]);
    }

    /**
     * Application queued for admin review.
     */
    public function underReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Enrollment::STATUS_UNDER_REVIEW,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Application approved by an administrator.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Enrollment::STATUS_APPROVED,
            'reviewed_at' => now(),
            'approved_at' => now(),
        ]);
    }

    /**
     * Application rejected by an administrator.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Enrollment::STATUS_REJECTED,
            'reviewed_at' => now(),
            'rejected_at' => now(),
        ]);
    }

    /**
     * Application placed on the waitlist.
     */
    public function waitlisted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Enrollment::STATUS_WAITLISTED,
        ]);
    }

    /**
     * Application cancelled by the applicant.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Enrollment::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);
    }

    /**
     * Payment submitted and awaiting verification.
     */
    public function pendingVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => Enrollment::PAYMENT_PENDING_VERIFICATION,
        ]);
    }

    /**
     * Payment verified by an administrator.
     */
    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => Enrollment::PAYMENT_VERIFIED,
        ]);
    }

    /**
     * Payment rejected by an administrator.
     */
    public function paymentRejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => Enrollment::PAYMENT_REJECTED,
        ]);
    }
}
