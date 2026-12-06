<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\TrainingLocation;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\EnrollmentWizard;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentStepTwoEarlyBirdTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_step_two_shows_early_bird_deadline_and_remaining_slots(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $deadline = now()->addWeeks(2)->startOfDay();
        $program = TrainingProgram::factory()->create([
            'early_bird_slots' => 7,
            'early_bird_deadline' => $deadline->toDateString(),
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->get(route('applicant.enrollment.create', ['step' => 2]))
            ->assertOk()
            ->assertSee('7 early bird slots left', false)
            ->assertSee('until '.$deadline->format('M j, Y'), false)
            ->assertSee('You are eligible for Early Bird', false);
    }

    public function test_step_two_rejects_early_bird_after_deadline(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $deadline = now()->subWeek()->startOfDay();
        $program = TrainingProgram::factory()->earlyBirdPassed()->create([
            'early_bird_deadline' => $deadline->toDateString(),
            'early_bird_slots' => 5,
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 2]))
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload(
                $program->id,
                Enrollment::TYPE_EARLY_BIRD,
            ))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionHasErrors([
                'enrollment_type' => 'Early bird enrollment ended on '.$deadline->format('M j, Y').'. Please select Regular.',
            ]);
    }

    public function test_step_two_rejects_early_bird_when_slots_are_full(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->earlyBirdSoldOut()->create([
            'early_bird_deadline' => now()->addWeek()->toDateString(),
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 2]))
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload(
                $program->id,
                Enrollment::TYPE_EARLY_BIRD,
            ))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionHasErrors([
                'enrollment_type' => 'No early bird slots remain for this program. Please select Regular.',
            ]);
    }

    public function test_step_two_accepts_early_bird_when_eligible(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create([
            'early_bird_slots' => 4,
            'early_bird_deadline' => now()->addWeeks(2)->toDateString(),
        ]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepOneData(),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 2]), $this->stepTwoPayload(
                $program->id,
                Enrollment::TYPE_EARLY_BIRD,
            ))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame(Enrollment::TYPE_EARLY_BIRD, session('enrollment_wizard.enrollment_type'));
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
    private function stepTwoPayload(int $programId, string $enrollmentType): array
    {
        return [
            'training_program_id' => $programId,
            'enrollment_type' => $enrollmentType,
            'training_location_id' => TrainingLocation::factory()->create()->id,
            'previous_repair_experience' => 'none',
            'technician_knowledge' => ApplicantProfile::TECHNICIAN_KNOWLEDGE_BEGINNER,
            'occupation' => 'Student',
        ];
    }
}
