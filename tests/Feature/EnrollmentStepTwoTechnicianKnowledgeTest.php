<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\TrainingLocation;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\EnrollmentWizard;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentStepTwoTechnicianKnowledgeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_step_two_form_shows_technician_knowledge_select(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->get(route('applicant.enrollment.create', ['step' => 2]))
            ->assertOk()
            ->assertSee('Technician Knowledge', false)
            ->assertSee('Beginner — zero knowledge', false)
            ->assertSee('Moderate — has some knowledge', false)
            ->assertSee('Intermediate — fairly advanced', false)
            ->assertSee('Advanced — has full knowledge', false);
    }

    public function test_step_two_requires_technician_knowledge(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $payload = $this->stepTwoPayload($program->id);
        unset($payload['technician_knowledge']);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 2]))
            ->post(route('applicant.enrollment.save', ['step' => 2]), $payload)
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionHasErrors('technician_knowledge');
    }

    public function test_step_two_persists_technician_knowledge_in_wizard_session(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload(
                $program->id,
                ApplicantProfile::TECHNICIAN_KNOWLEDGE_MODERATE,
            ))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]));

        $this->assertSame(
            ApplicantProfile::TECHNICIAN_KNOWLEDGE_MODERATE,
            session('enrollment_wizard.technician_knowledge')
        );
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
     * @return array<string, mixed>
     */
    private function stepTwoPayload(int $programId, string $technicianKnowledge = ApplicantProfile::TECHNICIAN_KNOWLEDGE_BEGINNER): array
    {
        return [
            'training_program_id' => $programId,
            'enrollment_type' => 'regular',
            'training_location_id' => TrainingLocation::factory()->create()->id,
            'previous_repair_experience' => 'none',
            'technician_knowledge' => $technicianKnowledge,
            'occupation' => 'Student',
        ];
    }
}
