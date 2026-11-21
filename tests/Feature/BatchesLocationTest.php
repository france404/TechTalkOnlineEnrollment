<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingLocation;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BatchesLocationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_enrollment_step_one_requires_region(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->from(route('applicant.enrollment.create', ['step' => 1]))
            ->post(route('applicant.enrollment.save', ['step' => 1]), $this->stepOnePayload(region: null))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 1]))
            ->assertSessionHasErrors('region');
    }

    public function test_enrollment_step_one_persists_region_in_wizard_session(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->post(route('applicant.enrollment.save', ['step' => 1]), $this->stepOnePayload(
                region: ApplicantProfile::REGION_VISAYAS
            ))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]));

        $this->assertSame(
            ApplicantProfile::REGION_VISAYAS,
            session('enrollment_wizard.region')
        );
    }

    public function test_admin_can_filter_enrolled_students_by_region(): void
    {
        $admin = User::factory()->admin()->create();
        $program = TrainingProgram::factory()->create();

        $luzonApplicant = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'first_name' => 'Luzon',
            'middle_name' => null,
            'last_name' => 'Student',
            'suffix' => null,
        ]);
        ApplicantProfile::factory()->create([
            'user_id' => $luzonApplicant->id,
            'region' => ApplicantProfile::REGION_LUZON,
        ]);
        Enrollment::factory()->approved()->create([
            'user_id' => $luzonApplicant->id,
            'training_program_id' => $program->id,
        ]);

        $visayasApplicant = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'first_name' => 'Visayas',
            'middle_name' => null,
            'last_name' => 'Learner',
            'suffix' => null,
        ]);
        ApplicantProfile::factory()->create([
            'user_id' => $visayasApplicant->id,
            'region' => ApplicantProfile::REGION_VISAYAS,
        ]);
        Enrollment::factory()->approved()->create([
            'user_id' => $visayasApplicant->id,
            'training_program_id' => $program->id,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.batches-location.enrolled-students', ['region' => ApplicantProfile::REGION_LUZON]));

        $response->assertOk();
        $response->assertSee($luzonApplicant->full_name, false);
        $response->assertSee($luzonApplicant->email, false);
        $response->assertDontSee($visayasApplicant->email, false);
    }

    public function test_admin_can_manage_training_locations(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.batches-location.locations.store'), [
                'name' => 'Cebu Training Hub',
                'region' => ApplicantProfile::REGION_VISAYAS,
                'address' => 'Cebu City',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.batches-location.locations.index'))
            ->assertSessionHas('success');

        $location = TrainingLocation::query()->where('name', 'Cebu Training Hub')->first();
        $this->assertNotNull($location);
        $this->assertSame(ApplicantProfile::REGION_VISAYAS, $location->region);
        $this->assertTrue($location->is_active);

        $this->actingAs($admin)
            ->get(route('admin.batches-location.locations.index'))
            ->assertOk()
            ->assertSee('Cebu Training Hub', false)
            ->assertSee('Visayas', false);

        TrainingBatch::factory()->create([
            'venue' => 'TechTalk Main Campus',
            'training_program_id' => TrainingProgram::factory(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.batches-location.locations.index'))
            ->assertOk()
            ->assertSee('TechTalk Main Campus', false);
    }

    /**
     * @return array<string, mixed>
     */
    private function stepOnePayload(?string $region): array
    {
        $payload = [
            'first_name' => 'Juan',
            'middle_name' => 'Reyes',
            'last_name' => 'Dela Cruz',
            'suffix' => null,
            'date_of_birth' => now()->subYears(20)->toDateString(),
            'gender' => 'male',
            'civil_status' => 'single',
            'complete_address' => '123 Main St, Cebu City',
            'contact_number' => '09171234567',
            'email' => 'juan@example.com',
            'emergency_contact_person' => 'Maria Dela Cruz',
            'emergency_contact_number' => '09179876543',
        ];

        if ($region !== null) {
            $payload['region'] = $region;
        }

        return $payload;
    }
}
