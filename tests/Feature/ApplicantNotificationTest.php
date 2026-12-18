<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use App\Notifications\EnrollmentStatusChanged;
use App\Services\EmailOutbox;
use App\Support\SidebarBadges;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ApplicantNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_view_notifications(): void
    {
        $this->get(route('applicant.notifications'))
            ->assertRedirect();
    }

    public function test_applicant_can_view_and_mark_notifications_as_read(): void
    {
        $applicant = User::factory()->create();
        $enrollment = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_APPROVED,
        ]);

        $applicant->notifyNow(new EnrollmentStatusChanged($enrollment, Enrollment::STATUS_PENDING));

        $notification = $applicant->notifications()->first();

        $this->assertNotNull($notification);

        $this->actingAs($applicant)
            ->get(route('applicant.notifications'))
            ->assertOk()
            ->assertSee('Enrollment Approved', false)
            ->assertSee($enrollment->reference_number);

        $this->actingAs($applicant)
            ->get(route('applicant.notifications.read', $notification->id))
            ->assertRedirect(route('applicant.enrollments.show', $enrollment));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_database_notification_is_stored_immediately_when_default_queue_is_database(): void
    {
        config(['queue.default' => 'database']);

        $applicant = User::factory()->create();
        $enrollment = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_APPROVED,
        ]);

        $applicant->notify(new EnrollmentStatusChanged($enrollment, Enrollment::STATUS_PENDING));

        $this->assertSame(1, $applicant->fresh()->unreadNotifications()->count());
        $this->assertDatabaseCount('notifications', 1);
        $this->assertGreaterThanOrEqual(1, DB::table('jobs')->count());
    }

    public function test_applicant_can_mark_all_notifications_as_read(): void
    {
        $applicant = User::factory()->create();
        $first = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_APPROVED,
        ]);
        $second = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_UNDER_REVIEW,
        ]);

        $applicant->notifyNow(new EnrollmentStatusChanged($first, Enrollment::STATUS_PENDING));
        $applicant->notifyNow(new EnrollmentStatusChanged($second, Enrollment::STATUS_PENDING));

        $this->assertSame(2, $applicant->fresh()->unreadNotifications()->count());

        $this->actingAs($applicant)
            ->post(route('applicant.notifications.read-all'))
            ->assertRedirect(route('applicant.notifications'));

        $this->assertSame(0, $applicant->fresh()->unreadNotifications()->count());
    }

    public function test_opening_a_notification_keeps_the_session_when_the_stored_url_uses_another_host(): void
    {
        $applicant = User::factory()->create();
        $enrollment = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_APPROVED,
        ]);

        $applicant->notifyNow(new EnrollmentStatusChanged($enrollment, Enrollment::STATUS_PENDING));

        $notification = $applicant->notifications()->first();

        $this->assertNotNull($notification);

        $data = $notification->data;
        $data['url'] = 'http://localhost:8000/portal/my-enrollment/'.$enrollment->id;
        $notification->forceFill(['data' => $data])->save();

        $response = $this->actingAs($applicant)
            ->get('http://127.0.0.1/portal/notifications/'.$notification->id.'/read');

        $location = (string) $response->headers->get('Location');

        $response->assertRedirect();
        $this->assertStringContainsString('/portal/my-enrollment/'.$enrollment->id, $location);
        $this->assertStringNotContainsString('localhost', (string) parse_url($location, PHP_URL_HOST));
        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($applicant)
            ->get($location)
            ->assertOk();
    }

    public function test_unread_badge_count_updates_immediately_after_a_notification_is_stored(): void
    {
        $applicant = User::factory()->create();
        $enrollment = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_APPROVED,
        ]);

        $this->actingAs($applicant);

        $this->assertSame(0, SidebarBadges::unreadCount($applicant->id));

        $applicant->notifyNow(new EnrollmentStatusChanged($enrollment, Enrollment::STATUS_PENDING));

        $this->assertSame(1, SidebarBadges::unreadCount($applicant->id));
    }

    public function test_local_status_notification_sends_mail_without_leaving_a_queued_job(): void
    {
        $this->app['env'] = 'local';
        config([
            'queue.default' => 'database',
            'mail.default' => 'array',
        ]);
        app(EmailOutbox::class)->clear();

        $applicant = User::factory()->create();
        $enrollment = Enrollment::factory()->for($applicant)->create([
            'status' => Enrollment::STATUS_APPROVED,
        ]);

        $applicant->notify(new EnrollmentStatusChanged($enrollment->load('program'), Enrollment::STATUS_PENDING));

        $outbox = app(EmailOutbox::class);

        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseCount('jobs', 0);
        $this->assertSame(1, $outbox->count());
        $this->assertStringContainsString('Enrollment Update', $outbox->all()[0]['subject']);
    }
}
