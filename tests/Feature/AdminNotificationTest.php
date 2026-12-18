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

    public function test_opening_an_admin_notification_keeps_the_session_when_the_stored_url_uses_another_host(): void
    {
        $admin = User::factory()->admin()->create();
        $enrollment = Enrollment::factory()->create();

        $admin->notify(new NewEnrollmentSubmitted($enrollment->load(['user', 'program'])));

        $notification = $admin->notifications()->first();

        $this->assertNotNull($notification);

        $data = $notification->data;
        $data['url'] = 'http://localhost:8000/admin/enrollments/'.$enrollment->id;
        $notification->forceFill(['data' => $data])->save();

        $response = $this->actingAs($admin)
            ->get('http://127.0.0.1/admin/notifications/'.$notification->id.'/read');

        $location = (string) $response->headers->get('Location');

        $response->assertRedirect();
        $this->assertStringContainsString('/admin/enrollments/'.$enrollment->id, $location);
        $this->assertStringNotContainsString('localhost', (string) parse_url($location, PHP_URL_HOST));
        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($admin)
            ->get($location)
            ->assertOk();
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
