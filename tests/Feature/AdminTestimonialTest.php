<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminTestimonialTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_open_admin_testimonials_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.testimonials.index'))
            ->assertRedirect(route('login'));
    }

    public function test_applicant_cannot_open_admin_testimonials_and_is_returned_to_dashboard(): void
    {
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->get(route('admin.testimonials.index'))
            ->assertRedirect(route('applicant.dashboard'));
    }

    public function test_admin_can_view_submitted_ratings(): void
    {
        $admin = User::factory()->admin()->create();
        $applicant = User::factory()->create([
            'first_name' => 'Angelica',
            'middle_name' => null,
            'last_name' => 'Reyes',
            'suffix' => null,
        ]);
        Testimonial::factory()->create([
            'user_id' => $applicant->id,
            'rating' => 5,
            'quote' => 'Very hands-on. The instructor lets you work on real devices.',
            'role_title' => 'Service Center Owner',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee($applicant->full_name, false)
            ->assertSee('5/5', false)
            ->assertSee('Very hands-on. The instructor lets you work on real devices.', false);
    }

    public function test_admin_can_hide_and_republish_a_testimonial(): void
    {
        $admin = User::factory()->admin()->create();
        $testimonial = Testimonial::factory()->create([
            'quote' => 'Small class size meant I received real guidance on the bench.',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.testimonials.unpublish', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'))
            ->assertSessionHas('success');

        $this->assertFalse($testimonial->fresh()->is_published);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertDontSee('Small class size meant I received real guidance on the bench.', false);

        $this->actingAs($admin)
            ->post(route('admin.testimonials.publish', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertTrue($testimonial->fresh()->is_published);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Small class size meant I received real guidance on the bench.', false);
    }

    public function test_applicant_cannot_hide_a_testimonial(): void
    {
        $applicant = User::factory()->create();
        $testimonial = Testimonial::factory()->create([
            'user_id' => $applicant->id,
        ]);

        $this->actingAs($applicant)
            ->post(route('admin.testimonials.unpublish', $testimonial))
            ->assertRedirect(route('applicant.dashboard'));

        $this->assertTrue($testimonial->fresh()->is_published);
    }
}
