<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\User;
use App\Notifications\EnrollmentStatusChanged;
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
}
