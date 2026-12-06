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

class UniqueGcashReferenceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_normalize_payer_reference_strips_spaces_and_punctuation(): void
    {
        $this->assertSame(
            '1048100712000',
            Payment::normalizePayerReference('1048 100 712000')
        );

        $this->assertSame(
            '1048100712000',
            Payment::normalizePayerReference('1048-100-712000')
        );
    }

    public function test_step_three_rejects_gcash_reference_already_in_database(): void
    {
        Storage::fake('local');

        Payment::factory()->create([
            'payer_reference' => '1048100712000',
        ]);

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id),
            ])
            ->from(route('applicant.enrollment.create', ['step' => 3]))
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'payer_reference' => '1048 100 712000',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionHasErrors([
                'payer_reference' => 'This GCash reference number has already been used. Please enter a different reference.',
            ]);
    }

    public function test_step_three_accepts_unused_gcash_reference_and_stores_normalized_value(): void
    {
        Storage::fake('local');

        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $program = TrainingProgram::factory()->create();

        $this->actingAs($applicant)
            ->withSession([
                EnrollmentWizard::SESSION_KEY => $this->completedStepsOneAndTwo($program->id),
            ])
            ->post(route('applicant.enrollment.save', ['step' => 3]), $this->stepThreePayload([
                'payer_reference' => '1048 100 712000',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 4]))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame('1048100712000', session('enrollment_wizard.payer_reference'));
    }

    public function test_step_three_rejects_gcash_reference_that_is_not_exactly_13_digits(): void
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
                'payer_reference' => '1048 100 71200',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 3]))
            ->assertSessionHasErrors([
                'payer_reference' => 'The GCash reference number must be exactly 13 digits.',
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function completedStepsOneAndTwo(int $programId): array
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
            'enrollment_type' => Enrollment::TYPE_REGULAR,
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
            'payer_reference' => '2099 100 712001',
            'amount' => Payment::AMOUNT_DOWN_PAYMENT,
            'remarks' => null,
            'payment_proof' => UploadedFile::fake()->image('gcash-proof.jpg'),
        ], $overrides);
    }
}
