<?php

namespace Tests\Unit;

use App\Support\Breadcrumbs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class BreadcrumbsTest extends TestCase
{
    public function test_admin_dashboard_is_a_single_current_crumb(): void
    {
        $this->bindNamedRoute('admin.dashboard');

        $items = Breadcrumbs::forRequest('Dashboard');

        $this->assertCount(1, $items);
        $this->assertSame('Dashboard', $items[0]['label']);
        $this->assertNull($items[0]['url']);
    }

    public function test_admin_nested_route_includes_dashboard_and_section_parents(): void
    {
        $this->bindNamedRoute('admin.programs.edit');

        $items = Breadcrumbs::forRequest('Program — Welding Basics');

        $this->assertCount(3, $items);
        $this->assertSame('Dashboard', $items[0]['label']);
        $this->assertSame(route('admin.dashboard'), $items[0]['url']);
        $this->assertSame('Training Programs', $items[1]['label']);
        $this->assertSame(route('admin.programs.index'), $items[1]['url']);
        $this->assertSame('Program — Welding Basics', $items[2]['label']);
        $this->assertNull($items[2]['url']);
    }

    public function test_applicant_enrollment_wizard_trail(): void
    {
        $this->bindNamedRoute('applicant.enrollment.create');

        $items = Breadcrumbs::forRequest('Enrollment — Personal Information');

        $this->assertCount(3, $items);
        $this->assertSame('Home', $items[0]['label']);
        $this->assertSame(route('applicant.dashboard'), $items[0]['url']);
        $this->assertSame('Enrollment', $items[1]['label']);
        $this->assertSame(route('applicant.enrollment.start'), $items[1]['url']);
        $this->assertSame('Enrollment — Personal Information', $items[2]['label']);
        $this->assertNull($items[2]['url']);
    }

    public function test_unmapped_admin_route_falls_back_to_dashboard_and_page_title(): void
    {
        $this->bindNamedRoute('admin.reports.export');

        $items = Breadcrumbs::forRequest('Export');

        $this->assertCount(2, $items);
        $this->assertSame('Dashboard', $items[0]['label']);
        $this->assertSame(route('admin.dashboard'), $items[0]['url']);
        $this->assertSame('Export', $items[1]['label']);
        $this->assertNull($items[1]['url']);
    }

    private function bindNamedRoute(string $routeName): void
    {
        $route = Route::getRoutes()->getByName($routeName);
        $this->assertNotNull($route, "Route [{$routeName}] was not registered.");

        $request = Request::create('/', 'GET');
        $request->setRouteResolver(fn () => $route);
        $this->app->instance('request', $request);
    }
}
