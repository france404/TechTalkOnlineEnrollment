<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use App\Notifications\NewEnrollmentSubmitted;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_view_admin_notifications(): void
    {
        $this->get(route('admin.notifications'))
            ->assertRedirect();
    }

    public function test_applicant_cannot_view_admin_notifications(): void
    {
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->get(route('admin.notifications'))
            ->assertRedirect(route('applicant.dashboard'));
    }

    public function test_admin_receives_database_notification_immediately_and_can_open_it(): void
    {
        config(['queue.default' => 'database']);

        $admin = User::factory()->admin()->create();
        $enrollment = Enrollment::factory()->create();

        $admin->notify(new NewEnrollmentSubmitted($enrollment->load(['user', 'program'])));

        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());

        $notification = $admin->notifications()->first();

        $this->actingAs($admin)
            ->get(route('admin.notifications'))
            ->assertOk()
            ->assertSee('New Enrollment', false)
            ->assertSee($enrollment->reference_number);

        $this->actingAs($admin)
            ->get(route('admin.notifications.read', $notification->id))
            ->assertRedirect(route('admin.enrollments.show', $enrollment));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_admin_layout_shows_notification_button(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.notifications'), false)
            ->assertSee('aria-label="Notifications"', false);
    }
}
