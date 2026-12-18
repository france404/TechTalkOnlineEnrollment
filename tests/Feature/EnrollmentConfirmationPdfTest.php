<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnrollmentConfirmationPdfTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_confirmation_page_directs_payment_to_official_facebook(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $applicant->id,
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.enrollments.confirmation', $enrollment))
            ->assertOk()
            ->assertSee('Payment & Faster Review', false)
            ->assertSee('For payment and a faster review, message our official Facebook account.', false)
            ->assertSee('MESSAGE US ON FACEBOOK', false)
            ->assertSee('arrange your payment there.', false);
    }

    public function test_applicant_can_download_confirmation_pdf(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $applicant->id,
        ]);

        $response = $this->actingAs($applicant)
            ->get(route('applicant.enrollments.confirmation.print', $enrollment));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'attachment; filename=',
            (string) $response->headers->get('content-disposition')
        );
        $this->assertStringContainsString(
            $enrollment->reference_number,
            (string) $response->headers->get('content-disposition')
        );
    }

    public function test_other_applicant_cannot_download_confirmation_pdf(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $other = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = Enrollment::factory()->create([
            'user_id' => $owner->id,
        ]);

        $this->actingAs($other)
            ->get(route('applicant.enrollments.confirmation.print', $enrollment))
            ->assertForbidden();
    }
}
