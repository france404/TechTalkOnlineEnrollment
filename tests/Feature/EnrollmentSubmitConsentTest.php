<?php

namespace Tests\Feature;

use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\EnrollmentWizard;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentSubmitConsentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_review_step_marks_privacy_consent_as_required(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => [
                    'training_program_id' => $program->id,
                    'enrollment_type' => 'regular',
                ],
            ])
            ->get(route('applicant.enrollment.create', ['step' => 3]))
            ->assertOk()
            ->assertSee('id="privacy-consent"', false)
            ->assertSee('name="privacy"', false)
            ->assertSee('required', false)
            ->assertSee('You must consent to the Data Privacy Act before submitting your application.', false);
    }

    public function test_submit_is_rejected_without_privacy_consent(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->from(route('applicant.enrollment.create', ['step' => 3]))
            ->post(route('applicant.enrollment.submit'), [
                'terms' => '1',
            ])
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionHasErrors([
                'privacy' => 'You must consent to the Data Privacy Act before submitting your application.',
            ]);
    }
}
