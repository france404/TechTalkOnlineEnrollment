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

    public function test_step_two_does_not_collect_technician_knowledge(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload($program->id))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionDoesntHaveErrors();

        $this->assertArrayNotHasKey('technician_knowledge', session('enrollment_wizard'));
        $this->assertArrayNotHasKey('previous_repair_experience', session('enrollment_wizard'));
        $this->assertArrayNotHasKey('occupation', session('enrollment_wizard'));
        $this->assertArrayNotHasKey('training_location_id', session('enrollment_wizard'));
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
