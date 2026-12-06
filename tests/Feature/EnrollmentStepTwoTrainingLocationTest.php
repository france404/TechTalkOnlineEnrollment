<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingLocation;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\EnrollmentWizard;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentStepTwoTrainingLocationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_step_two_shows_active_training_locations_from_admin(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $active = TrainingLocation::factory()->create([
            'name' => 'Cebu Training Hub',
            'region' => ApplicantProfile::REGION_VISAYAS,
            'is_active' => true,
        ]);
        TrainingLocation::factory()->inactive()->create([
            'name' => 'Hidden Inactive Site',
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->get(route('applicant.enrollment.create', ['step' => 2]))
            ->assertOk()
            ->assertSee('Training Location', false)
            ->assertSee($active->name, false)
            ->assertDontSee('Hidden Inactive Site', false);
    }

    public function test_step_two_requires_training_location(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 2]))
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload($program->id, [
                'training_location_id' => null,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionHasErrors([
                'training_location_id' => 'Please select a training location.',
            ]);
    }

    public function test_step_two_rejects_inactive_training_location(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();
        $inactive = TrainingLocation::factory()->inactive()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 2]))
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload($program->id, [
                'training_location_id' => $inactive->id,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionHasErrors('training_location_id');
    }

    public function test_step_two_persists_training_location_in_wizard_session(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();
        $location = TrainingLocation::factory()->create([
            'name' => 'Manila Board Lab',
            'region' => ApplicantProfile::REGION_LUZON,
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload($program->id, [
                'training_location_id' => $location->id,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionDoesntHaveErrors();

        $this->assertEquals($location->id, (int) session('enrollment_wizard.training_location_id'));
    }

    public function test_step_two_persists_preferred_batch_selection(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();
        $batch = TrainingBatch::factory()->create([
            'training_program_id' => $program->id,
            'name' => 'Batch 1 - January 2027',
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->get(route('applicant.enrollment.create', ['step' => 2]))
            ->assertOk()
            ->assertSee('Batch 1 - January 2027', false)
            ->assertSee('selectBatch', false);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload($program->id, [
                'training_batch_id' => $batch->id,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionDoesntHaveErrors();

        $this->assertEquals($batch->id, (int) session('enrollment_wizard.training_batch_id'));
    }

    /**
     * @return array<string, mixed>
     */
    private function completedStepOneData(): array
    {
        return [
            'first_name' => 'Juan',
            'middle_name' => 'Reyes',
            'last_name' => 'Dela Cruz',
            'suffix' => null,
            'date_of_birth' => now()->subYears(20)->toDateString(),
            'gender' => 'male',
            'civil_status' => 'single',
            'complete_address' => '123 Main St, Cebu City',
            'region' => ApplicantProfile::REGION_VISAYAS,
            'contact_number' => '09171234567',
            'email' => 'juan@example.com',
            'emergency_contact_person' => 'Maria Dela Cruz',
            'emergency_contact_number' => '09179876543',
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function stepTwoPayload(int $programId, array $overrides = []): array
    {
        $location = TrainingLocation::factory()->create();

        return array_merge([
            'training_program_id' => $programId,
            'enrollment_type' => Enrollment::TYPE_REGULAR,
            'training_location_id' => $location->id,
            'previous_repair_experience' => 'none',
            'technician_knowledge' => ApplicantProfile::TECHNICIAN_KNOWLEDGE_BEGINNER,
            'occupation' => 'Student',
        ], $overrides);
    }
}
