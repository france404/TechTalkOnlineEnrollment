<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentTrackerConfirmationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_step_five_is_complete_when_approved_with_verified_down_payment(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->approved()->create([
            'user_id' => $applicant->id,
            'fee_amount' => 20000,
            'payment_status' => Enrollment::PAYMENT_PARTIALLY_PAID,
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 5000,
            'status' => Payment::STATUS_VERIFIED,
            'payer_reference' => '1048100712111',
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 15000,
            'status' => Payment::STATUS_PENDING_VERIFICATION,
            'payer_reference' => '1048100712112',
        ]);

        $this->assertTrue($enrollment->fresh()->isConfirmed());

        $steps = $enrollment->fresh()->trackerSteps();
        $this->assertTrue($steps[4]['complete']);
        $this->assertSame('Enrollment Confirmed', $steps[4]['label']);

        $this->actingAs($applicant)
            ->get(route('applicant.enrollments.show', $enrollment))
            ->assertOk()
            ->assertSee('Enrollment Confirmed', false);
    }

    public function test_step_five_stays_incomplete_when_approved_but_no_verified_payment(): void
    {
        $enrollment = Enrollment::factory()->approved()->create([
            'fee_amount' => 20000,
            'payment_status' => Enrollment::PAYMENT_PENDING_VERIFICATION,
        ]);

        Payment::factory()->create([
            'enrollment_id' => $enrollment->id,
            'amount' => 5000,
            'status' => Payment::STATUS_PENDING_VERIFICATION,
            'payer_reference' => '1048100712113',
        ]);

        $this->assertFalse($enrollment->fresh()->isConfirmed());
        $this->assertFalse($enrollment->fresh()->trackerSteps()[4]['complete']);
    }
}
