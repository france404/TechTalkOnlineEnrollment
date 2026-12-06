<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BreadcrumbLayoutRenderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_pages_render_breadcrumb_navigation(): void
    {
        $admin = User::factory()->admin()->create();

        $routes = [
            'admin.dashboard',
            'admin.programs.index',
            'admin.programs.create',
            'admin.notifications',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('aria-label="Breadcrumb"', false);
        }
    }

    public function test_applicant_pages_render_breadcrumb_navigation(): void
    {
        $applicant = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
        ]);

        $routes = [
            'applicant.dashboard',
            'applicant.enrollments.index',
            'applicant.payments.index',
            'applicant.profile',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($applicant)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('aria-label="Breadcrumb"', false);
        }
    }

    public function test_admin_nested_page_breadcrumb_links_to_section_index(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.programs.create'))
            ->assertOk()
            ->assertSee('aria-label="Breadcrumb"', false)
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('admin.programs.index'), false)
            ->assertSee('Training Programs', false);
    }
}
