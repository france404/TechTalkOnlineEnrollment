<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentSubmissionRequest;
use App\Models\Enrollment;
use App\Models\User;
use App\Notifications\NewPaymentSubmitted;
use App\Services\PaymentService;
use App\Services\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $enrollments = Enrollment::with(['program', 'payments'])
            ->where('user_id', auth()->id())
            ->whereNotIn('status', [Enrollment::STATUS_REJECTED, Enrollment::STATUS_CANCELLED])
            ->latest()
            ->get();

        return view('applicant.payments', [
            'enrollments' => $enrollments,
            'settings' => app(Settings::class),
        ]);
    }

    public function create(Enrollment $enrollment): View
    {
        $this->authorize('pay', $enrollment);

        if (in_array($enrollment->payment_status, [Enrollment::PAYMENT_VERIFIED, Enrollment::PAYMENT_PENDING_VERIFICATION], true)) {
            return view('applicant.payments-already-submitted', ['enrollment' => $enrollment->load('program')]);
        }

        return view('applicant.payment-form', [
            'enrollment' => $enrollment->load('program'),
            'settings' => app(Settings::class),
        ]);
    }

    public function store(PaymentSubmissionRequest $request, Enrollment $enrollment, PaymentService $paymentService): RedirectResponse
    {
        $this->authorize('pay', $enrollment);

        try {
            $payment = $paymentService->submit($enrollment, $request->user(), $request->validated(), $request->file('payment_proof'));
        } catch (\RuntimeException $exception) {
            return redirect()->route('applicant.payments.create', $enrollment)
                ->with('error', $exception->getMessage());
        }

        User::notifyAdmins(new NewPaymentSubmitted($payment));

        return redirect()->route('applicant.enrollments.show', $enrollment)
            ->with('success', "Payment {$payment->reference_number} submitted. It will be reviewed by the admissions team within 1-2 business days.");
    }
}
