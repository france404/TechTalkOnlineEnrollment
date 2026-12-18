<?php

namespace Tests\Feature;

use App\Models\ApplicantProfile;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Notifications\EnrollmentStatusChanged;
use App\Notifications\LoginOtpNotification;
use App\Notifications\PaymentStatusChanged;
use App\Services\EmailOutbox;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminTestingPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['mail.default' => 'array']);
        app(EmailOutbox::class)->clear();
    }

    public function test_admin_testing_index_redirects_to_mock_data(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.testing.index'))
            ->assertRedirect(route('admin.testing.mock-data'));
    }

    public function test_admin_can_view_mock_data_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.testing.mock-data'))
            ->assertOk()
            ->assertSee('Generate mock data', false)
            ->assertSee('Mock data', false)
            ->assertDontSee(route('admin.testing.email-outbox'), false);
    }

    public function test_admin_can_view_email_outbox_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.testing.email-outbox'))
            ->assertOk()
            ->assertSee('Email outbox', false)
            ->assertSee('Inbox', false)
            ->assertSee('Live', false);
    }

    public function test_applicant_cannot_access_testing_pages(): void
    {
        $applicant = User::factory()->create(['role' => User::ROLE_APPLICANT]);

        $this->actingAs($applicant)
            ->get(route('admin.testing.mock-data'))
            ->assertRedirect();

        $this->actingAs($applicant)
            ->get(route('admin.testing.email-outbox'))
            ->assertRedirect();
    }

    public function test_admin_can_generate_mock_applicants(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.testing.mock-data.generate'), [
                'type' => 'applicants',
                'count' => 3,
            ])
            ->assertRedirect(route('admin.testing.mock-data'))
            ->assertSessionHas('success');

        $this->assertSame(3, User::query()->where('role', User::ROLE_APPLICANT)->count());
        $this->assertSame(3, ApplicantProfile::query()->count());
    }

    public function test_admin_can_generate_mock_enrollments(): void
    {
        $admin = User::factory()->admin()->create();
        TrainingProgram::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.testing.mock-data.generate'), [
                'type' => 'enrollments',
                'count' => 2,
            ])
            ->assertRedirect(route('admin.testing.mock-data'))
            ->assertSessionHas('success');

        $this->assertSame(2, Enrollment::query()->count());
        $this->assertSame(2, User::query()->where('role', User::ROLE_APPLICANT)->count());
    }

    public function test_admin_can_generate_mock_payments(): void
    {
        $admin = User::factory()->admin()->create();
        TrainingProgram::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.testing.mock-data.generate'), [
                'type' => 'payments',
                'count' => 2,
            ])
            ->assertRedirect(route('admin.testing.mock-data'))
            ->assertSessionHas('success');

        $this->assertSame(2, Payment::query()->count());
        $this->assertSame(2, Enrollment::query()->count());
    }

    public function test_mock_generation_validates_count(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.testing.mock-data'))
            ->post(route('admin.testing.mock-data.generate'), [
                'type' => 'applicants',
                'count' => 100,
            ])
            ->assertRedirect(route('admin.testing.mock-data'))
            ->assertSessionHasErrors('count');
    }

    public function test_admin_can_send_login_otp_test_email_and_capture_in_outbox(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.testing.email-outbox.send'), [
                'type' => 'login_otp',
            ])
            ->assertRedirect(route('admin.testing.email-outbox'))
            ->assertSessionHas('success');

        $outbox = app(EmailOutbox::class);

        $this->assertSame(1, $outbox->count());
        $this->assertStringContainsString('login verification code', $outbox->all()[0]['subject']);
        $this->assertContains($admin->email, $outbox->all()[0]['to']);
    }

    public function test_admin_can_send_enrollment_status_test_email(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        TrainingProgram::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.testing.email-outbox.send'), [
                'type' => 'enrollment_status',
            ])
            ->assertRedirect(route('admin.testing.email-outbox'))
            ->assertSessionHas('success');

        Notification::assertSentTo($admin, EnrollmentStatusChanged::class);
    }

    public function test_admin_can_send_payment_status_test_email(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        TrainingProgram::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.testing.email-outbox.send'), [
                'type' => 'payment_status',
            ])
            ->assertRedirect(route('admin.testing.email-outbox'))
            ->assertSessionHas('success');

        Notification::assertSentTo($admin, PaymentStatusChanged::class);
    }

    public function test_admin_can_fetch_and_clear_email_outbox_messages(): void
    {
        $admin = User::factory()->admin()->create();
        $admin->notifyNow(new LoginOtpNotification('654321'));

        $this->assertSame(1, app(EmailOutbox::class)->count());

        $this->actingAs($admin)
            ->getJson(route('admin.testing.email-outbox.messages'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonCount(1, 'messages');

        $this->actingAs($admin)
            ->postJson(route('admin.testing.email-outbox.clear'))
            ->assertOk()
            ->assertJson(['cleared' => true]);

        $this->assertSame(0, app(EmailOutbox::class)->count());
    }

    public function test_outbound_mail_is_captured_for_any_recipient(): void
    {
        $applicant = User::factory()->create([
            'role' => User::ROLE_APPLICANT,
            'email' => 'test.applicant@gmail.com',
        ]);

        $applicant->notifyNow(new LoginOtpNotification('999111'));

        $messages = app(EmailOutbox::class)->all();

        $this->assertCount(1, $messages);
        $this->assertContains('test.applicant@gmail.com', $messages[0]['to']);
    }
}
