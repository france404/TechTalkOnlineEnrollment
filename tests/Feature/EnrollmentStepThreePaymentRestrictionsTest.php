<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\TrainingLocation;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\EnrollmentWizard;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnrollmentStepThreePaymentRestrictionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_step_three_shows_gcash_only_and_amount_dropdown_for_regular(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create(['fee' => 20000, 'early_bird_fee' => 15000]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id, Enrollment::TYPE_REGULAR),
            ])
            ->get(route('applicant.enrollment.create', ['step' => 3]))
            ->assertOk()
            ->assertSee('GCash', false)
            ->assertDontSee('Maya', false)
            ->assertSee('PHP 5,000 — Down Payment', false)
            ->assertSee('PHP 20,000 — Regular (Full Payment)', false)
            ->assertDontSee('PHP 15,000 — Early Bird (Full Payment)', false)
            ->assertSee('Official payments are accepted through GCash only.', false);
    }

    public function test_step_three_shows_early_bird_amount_option(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create(['fee' => 20000, 'early_bird_fee' => 15000]);

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id, Enrollment::TYPE_EARLY_BIRD),
            ])
            ->get(route('applicant.enrollment.create', ['step' => 3]))
            ->assertOk()
            ->assertSee('PHP 5,000 — Down Payment', false)
            ->assertSee('PHP 15,000 — Early Bird (Full Payment)', false)
            ->assertDontSee('PHP 20,000 — Regular (Full Payment)', false);
    }

    public function test_step_three_rejects_amount_not_in_dropdown(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id, Enrollment::TYPE_REGULAR),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 3]))
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'amount' => 4999,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionHasErrors([
                'amount' => 'Please select a valid payment amount from the list.',
            ]);
    }

    public function test_step_three_rejects_early_bird_amount_for_regular_enrollment(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id, Enrollment::TYPE_REGULAR),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 3]))
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'amount' => Payment::AMOUNT_EARLY_BIRD,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionHasErrors('amount');
    }

    public function test_step_three_rejects_non_gcash_payment_method(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 3]))
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'payment_method' => 'Maya',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionHasErrors([
                'payment_method' => 'Only GCash payments are accepted.',
            ]);
    }

    public function test_step_three_accepts_gcash_payment_at_down_payment_amount(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'amount' => Payment::AMOUNT_DOWN_PAYMENT,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 4]))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame(Payment::METHOD_GCASH, session('enrollment_wizard.payment_method'));
        $this->assertEquals(Payment::AMOUNT_DOWN_PAYMENT, (float) session('enrollment_wizard.amount'));
        $this->assertNotEmpty(session('enrollment_wizard.payment_proof.temp_path'));
    }

    public function test_step_three_accepts_regular_full_payment_amount(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id, Enrollment::TYPE_REGULAR),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'amount' => Payment::AMOUNT_REGULAR,
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 4]))
            ->assertSessionDoesntHaveErrors();

        $this->assertEquals(Payment::AMOUNT_REGULAR, (float) session('enrollment_wizard.amount'));
    }

    /**
     * @return array<string, mixed>
     */
    private function completedStepsOneAndTwo(int $programId, string $enrollmentType = Enrollment::TYPE_REGULAR): array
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
            'training_program_id' => $programId,
            'enrollment_type' => $enrollmentType,
            'training_location_id' => TrainingLocation::factory()->create()->id,
            'previous_repair_experience' => 'none',
            'technician_knowledge' => ApplicantProfile::TECHNICIAN_KNOWLEDGE_BEGINNER,
            'occupation' => 'Student',
        ];
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function stepThreePayload(array $overrides = []): array
    {
        return array_merge([
            'payment_method' => Payment::METHOD_GCASH,
            'payer_name' => 'Juan Dela Cruz',
            'payer_reference' => '1048 100 712000',
            'amount' => Payment::AMOUNT_DOWN_PAYMENT,
            'remarks' => null,
            'payment_proof' => UploadedFile::fake()->image('gcash-proof.jpg'),
        ], $overrides);
    }
}
