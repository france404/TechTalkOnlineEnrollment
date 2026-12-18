<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentTrackerConfirmationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_enrollment_is_confirmed_when_approved(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->approved()->create([
            'user_id' => $applicant->id,
            'fee_amount' => 20000,
        ]);

        $this->assertTrue($enrollment->fresh()->isConfirmed());

        $steps = $enrollment->fresh()->trackerSteps();
        $this->assertCount(4, $steps);
        $this->assertTrue($steps[3]['complete']);
        $this->assertSame('Enrollment Confirmed', $steps[3]['label']);

        $this->actingAs($applicant)
            ->get(route('applicant.enrollments.show', $enrollment))
            ->assertOk()
            ->assertSee('Enrollment Confirmed', false);
    }

    public function test_enrollment_is_not_confirmed_when_pending(): void
    {
        $enrollment = Enrollment::factory()->create([
            'status' => Enrollment::STATUS_PENDING,
            'fee_amount' => 20000,
        ]);

        $this->assertFalse($enrollment->fresh()->isConfirmed());
        $this->assertFalse($enrollment->fresh()->trackerSteps()[3]['complete']);
    }
}
