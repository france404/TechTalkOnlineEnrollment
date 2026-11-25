<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateMockDataRequest;
use App\Http\Requests\SendTestNotificationRequest;
use App\Models\Enrollment;
use App\Notifications\EnrollmentStatusChanged;
use App\Notifications\LoginOtpNotification;
use App\Notifications\PaymentStatusChanged;
use App\Services\ActivityLogger;
use App\Services\EmailOutbox;
use App\Services\MockDataGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestingController extends Controller
{
    public function mockData(): View
    {
        return view('admin.testing.mock-data', [
            'mockTypes' => MockDataGenerator::types(),
        ]);
    }

    public function emailOutbox(EmailOutbox $outbox): View
    {
        return view('admin.testing.email-outbox', [
            'notificationTypes' => SendTestNotificationRequest::types(),
            'mailer' => config('mail.default'),
            'initialMessages' => $outbox->all(),
        ]);
    }

    public function emailOutboxMessages(EmailOutbox $outbox): JsonResponse
    {
        return response()->json([
            'count' => $outbox->count(),
            'messages' => $outbox->all(),
        ]);
    }

    public function clearEmailOutbox(
        Request $request,
        EmailOutbox $outbox,
        ActivityLogger $activityLogger,
    ): RedirectResponse|JsonResponse {
        $outbox->clear();

        $activityLogger->log(
            $request->user(),
            'testing_email_outbox_cleared',
            'Cleared the developer email outbox',
        );

        if ($request->expectsJson()) {
            return response()->json(['cleared' => true]);
        }

        return redirect()
            ->route('admin.testing.email-outbox')
            ->with('success', 'Email outbox cleared.');
    }

    public function generateMock(
        GenerateMockDataRequest $request,
        MockDataGenerator $generator,
        ActivityLogger $activityLogger,
    ): RedirectResponse {
        $type = $request->string('type')->toString();
        $count = $request->integer('count');

        $result = $generator->generate($type, $count);

        $activityLogger->log(
            $request->user(),
            'testing_mock_data_generated',
            $result['summary'],
            ['type' => $result['type'], 'created' => $result['created']],
        );

        return redirect()
            ->route('admin.testing.mock-data')
            ->with('success', $result['summary']);
    }

    public function sendNotification(
        SendTestNotificationRequest $request,
        MockDataGenerator $generator,
        ActivityLogger $activityLogger,
    ): RedirectResponse {
        $type = $request->string('type')->toString();
        $admin = $request->user();
        $label = SendTestNotificationRequest::types()[$type];

        match ($type) {
            SendTestNotificationRequest::TYPE_LOGIN_OTP => $admin->notifyNow(new LoginOtpNotification('123456')),
            SendTestNotificationRequest::TYPE_ENROLLMENT_STATUS => $admin->notifyNow(new EnrollmentStatusChanged(
                $generator->sampleEnrollment(),
                Enrollment::STATUS_PENDING,
            )),
            SendTestNotificationRequest::TYPE_PAYMENT_STATUS => $admin->notifyNow(new PaymentStatusChanged(
                $generator->samplePayment(),
            )),
        };

        $activityLogger->log(
            $admin,
            'testing_notification_sent',
            "Sent test {$label} notification to {$admin->email}",
            ['type' => $type, 'email' => $admin->email],
        );

        return redirect()
            ->route('admin.testing.email-outbox')
            ->with('success', "Sent test \"{$label}\" email to {$admin->email}. A copy is in the outbox.");
    }
}
