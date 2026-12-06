<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PortalLayoutRenderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_applicant_portal_pages_render_layout_with_bottom_nav(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
        ]);

        $routes = [
            'applicant.dashboard',
            'applicant.enrollments.index',
            'applicant.payments.index',
            'applicant.schedules',
            'applicant.profile',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($user)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('Portal bottom navigation', false)
                ->assertSee('Home', false)
                ->assertSee('Enroll', false)
                ->assertSee('Pay', false);
        }
    }
}
