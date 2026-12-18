<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Enrollment;
use App\Models\Testimonial;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ApplicantTestimonialTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_from_testimonial_page(): void
    {
        $this->get(route('applicant.testimonial'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_testimonial_button(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee(route('applicant.testimonial'), false)
            ->assertSee('TESTIMONIAL', false)
            ->assertSee('RATE TRAINING', false);
    }

    public function test_ineligible_applicant_sees_unlock_message_and_cannot_submit(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->get(route('applicant.testimonial'))
            ->assertOk()
            ->assertSee('Rating unlocks after training', false)
            ->assertSee('1 (lowest)', false)
            ->assertSee('5 (highest)', false);

        $this->actingAs($applicant)
            ->post(route('applicant.testimonial.store'), [
                'rating' => 5,
                'quote' => 'The training was hands-on and practical.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('testimonials', 0);
    }

    public function test_eligible_applicant_can_submit_rating_and_testimonial(): void
    {
        $applicant = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'first_name' => 'Joshua',
            'middle_name' => null,
            'last_name' => 'Mendoza',
            'suffix' => null,
        ]);
        $enrollment = $this->makeEligibleEnrollment($applicant);

        $this->actingAs($applicant)
            ->post(route('applicant.testimonial.store'), [
                'rating' => 5,
                'quote' => 'The board-level training changed everything for my shop.',
                'role_title' => 'Board-Level Technician',
            ])
            ->assertRedirect(route('applicant.testimonial'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('testimonials', [
            'user_id' => $applicant->id,
            'enrollment_id' => $enrollment->id,
            'rating' => 5,
            'quote' => 'The board-level training changed everything for my shop.',
            'role_title' => 'Board-Level Technician',
            'is_published' => true,
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('The board-level training changed everything for my shop.', false)
            ->assertSee('Joshua M.', false)
            ->assertSee('Board-Level Technician', false);
    }

    public function test_completed_batch_without_certificate_can_submit_lowest_rating(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $this->makeEligibleEnrollment($applicant, withCertificate: false);

        $this->actingAs($applicant)
            ->post(route('applicant.testimonial.store'), [
                'rating' => 1,
                'quote' => 'The sessions moved too quickly for a first-time trainee.',
            ])
            ->assertRedirect(route('applicant.testimonial'));

        $this->assertDatabaseHas('testimonials', [
            'user_id' => $applicant->id,
            'rating' => 1,
        ]);
    }

    public function test_applicant_can_update_existing_testimonial(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $enrollment = $this->makeEligibleEnrollment($applicant);
        Testimonial::factory()->create([
            'user_id' => $applicant->id,
            'enrollment_id' => $enrollment->id,
            'rating' => 3,
            'quote' => 'The first version of this review was too short.',
        ]);

        $this->actingAs($applicant)
            ->post(route('applicant.testimonial.store'), [
                'rating' => 4,
                'quote' => 'Updated review after more shop practice with the same skills.',
            ])
            ->assertRedirect(route('applicant.testimonial'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('testimonials', 1);
        $this->assertDatabaseHas('testimonials', [
            'user_id' => $applicant->id,
            'rating' => 4,
            'quote' => 'Updated review after more shop practice with the same skills.',
        ]);
    }

    /**
     * @return array<string, array{0: mixed}>
     */
    public static function invalidRatings(): array
    {
        return [
            'zero' => [0],
            'six' => [6],
            'text' => ['five'],
        ];
    }

    #[DataProvider('invalidRatings')]
    public function test_invalid_rating_is_rejected(mixed $rating): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $this->makeEligibleEnrollment($applicant);

        $this->actingAs($applicant)
            ->from(route('applicant.testimonial'))
            ->post(route('applicant.testimonial.store'), [
                'rating' => $rating,
                'quote' => 'The instructor explained each repair step clearly.',
            ])
            ->assertRedirect(route('applicant.testimonial'))
            ->assertSessionHasErrors([
                'rating' => 'Choose a rating from 1 (lowest) to 5 (highest).',
            ]);

        $this->assertDatabaseCount('testimonials', 0);
    }

    public function test_missing_rating_and_short_quote_are_rejected(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        $this->makeEligibleEnrollment($applicant);

        $this->actingAs($applicant)
            ->from(route('applicant.testimonial'))
            ->post(route('applicant.testimonial.store'), [
                'quote' => 'Too short',
            ])
            ->assertRedirect(route('applicant.testimonial'))
            ->assertSessionHasErrors([
                'rating' => 'Please rate the training from 1 to 5.',
                'quote' => 'Your testimonial must be at least 10 characters.',
            ]);
    }

    public function test_homepage_escapes_testimonial_quote(): void
    {
        $applicant = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'first_name' => 'Mark',
            'middle_name' => null,
            'last_name' => 'Dela Cruz',
            'suffix' => null,
        ]);
        Testimonial::factory()->create([
            'user_id' => $applicant->id,
            'quote' => '<script>alert("xss")</script> Hands-on labs were useful.',
            'role_title' => 'Freelance Technician',
            'rating' => 4,
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt; Hands-on labs were useful.', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_hidden_testimonial_does_not_replace_homepage_fallback(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);
        Testimonial::factory()->hidden()->create([
            'user_id' => $applicant->id,
            'quote' => 'This hidden review must stay off the public homepage.',
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertDontSee('This hidden review must stay off the public homepage.', false)
            ->assertSee('The board-level training changed everything for my shop.', false);
    }

    private function makeEligibleEnrollment(User $user, bool $withCertificate = true): Enrollment
    {
        $program = TrainingProgram::factory()->create();
        $batch = TrainingBatch::factory()->completed()->create([
            'training_program_id' => $program->id,
        ]);
        $enrollment = Enrollment::factory()->approved()->verified()->create([
            'user_id' => $user->id,
            'training_program_id' => $program->id,
            'training_batch_id' => $batch->id,
        ]);

        if ($withCertificate) {
            $admin = User::factory()->admin()->create();
            $certificateBatch = CertificateBatch::factory()->sent()->create([
                'training_batch_id' => $batch->id,
                'created_by' => $admin->id,
            ]);

            Certificate::factory()->create([
                'certificate_batch_id' => $certificateBatch->id,
                'enrollment_id' => $enrollment->id,
                'user_id' => $user->id,
                'recipient_name' => strtoupper($user->full_name),
                'status' => Certificate::STATUS_RELEASED,
                'file_path' => 'certificates/'.$certificateBatch->id.'/'.$user->id.'.png',
                'sent_at' => now(),
                'released_at' => now(),
            ]);
        }

        return $enrollment;
    }
}
