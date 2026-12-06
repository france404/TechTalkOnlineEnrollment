<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardStatLinksTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dashboard_stat_cards_link_to_related_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.applicants.index'), false)
            ->assertSee(route('admin.enrollments.index'), false)
            ->assertSee(route('admin.enrollments.index', ['status' => 'pending,under_review']), false)
            ->assertSee(route('admin.enrollments.index', ['status' => 'approved']), false)
            ->assertSee(route('admin.payments.index', ['status' => 'verified']), false)
            ->assertSee(route('admin.batches.index'), false)
            ->assertSee(route('admin.enrollments.index', ['status' => 'rejected']), false);
    }

    public function test_admin_can_filter_enrollments_by_multiple_statuses(): void
    {
        $admin = User::factory()->admin()->create();

        $pending = Enrollment::factory()->create(['status' => Enrollment::STATUS_PENDING]);
        $underReview = Enrollment::factory()->underReview()->create();
        $approved = Enrollment::factory()->approved()->create();

        $this->actingAs($admin)
            ->get(route('admin.enrollments.index', ['status' => 'pending,under_review']))
            ->assertOk()
            ->assertSee($pending->reference_number)
            ->assertSee($underReview->reference_number)
            ->assertDontSee($approved->reference_number);
    }
}
