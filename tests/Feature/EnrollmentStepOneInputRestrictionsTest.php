<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentStepOneInputRestrictionsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_step_one_rejects_numbers_in_first_and_last_name(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->from(route('applicant.enrollment.create', ['step' => 1]))
            ->post(route('applicant.enrollment.save', ['step' => 1]), $this->payload([
                'first_name' => 'Juan2',
                'last_name' => 'Dela3Cruz',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 1]))
            ->assertSessionHasErrors(['first_name', 'last_name']);
    }

    public function test_step_one_rejects_letters_in_contact_number(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->from(route('applicant.enrollment.create', ['step' => 1]))
            ->post(route('applicant.enrollment.save', ['step' => 1]), $this->payload([
                'contact_number' => '09ABC123456',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 1]))
            ->assertSessionHasErrors('contact_number');
    }

    public function test_step_one_accepts_letters_only_names_and_digits_only_contact(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->post(route('applicant.enrollment.save', ['step' => 1]), $this->payload())
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionDoesntHaveErrors();

        $this->assertSame('Juan', session('enrollment_wizard.first_name'));
        $this->assertSame('Dela Cruz', session('enrollment_wizard.last_name'));
        $this->assertSame('09171234567', session('enrollment_wizard.contact_number'));
    }

    public function test_step_one_allows_empty_emergency_contact(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->post(route('applicant.enrollment.save', ['step' => 1]), $this->payload([
                'emergency_contact_person' => '',
                'emergency_contact_number' => '',
            ]))
            ->assertRedirect(route('applicant.enrollment.create', ['step' => 2]))
            ->assertSessionDoesntHaveErrors();

        $this->assertNull(session('enrollment_wizard.emergency_contact_person'));
        $this->assertNull(session('enrollment_wizard.emergency_contact_number'));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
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
        ], $overrides);
    }
}
