<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollmentStepFourRequest;
use App\Http\Requests\EnrollmentStepOneRequest;
use App\Http\Requests\EnrollmentStepThreeRequest;
use App\Http\Requests\EnrollmentStepTwoRequest;
use App\Http\Requests\EnrollmentSubmitRequest;
use App\Models\Enrollment;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Notifications\NewEnrollmentSubmitted;
use App\Notifications\NewPaymentSubmitted;
use App\Services\EnrollmentService;
use App\Services\EnrollmentWizard;
use App\Services\PaymentService;
use App\Services\Settings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentWizardController extends Controller
{
    public function __construct(
        private EnrollmentWizard $wizard,
        private EnrollmentService $enrollmentService,
        private PaymentService $paymentService,
        private Settings $settings,
    ) {}

    /**
     * Start a new enrollment wizard (clears stale data).
     */
    public function start(Request $request): RedirectResponse
    {
        $this->wizard->purge($request);
        $this->wizard->forget($request);

        return redirect()->route('applicant.enrollment.create', ['step' => 1]);
    }

    /**
     * Show a wizard step.
     */
    public function show(Request $request, int $step): View|RedirectResponse
    {
        if (! $this->wizard->hasStep($step)) {
            abort(404);
        }

        $data = $this->wizard->data($request);

        if ($step > 1 && ! $this->wizard->stepCompleted($data, $step - 1)) {
            return redirect()->route('applicant.enrollment.create', [
                'step' => $this->wizard->firstIncompleteStep($data),
            ]);
        }

        return view('applicant.enrollment.steps.step-'.$step, [
            'step' => $step,
            'steps' => EnrollmentWizard::STEPS,
            'wizard' => $data,
            'programs' => $this->wizard->availablePrograms(),
            'settings' => $this->settings,
            'batches' => $this->wizard->availableBatches($data),
            'program' => $this->wizard->selectedProgram($data),
        ]);
    }

    /**
     * Persist a wizard step.
     */
    public function save(Request $request, int $step): RedirectResponse
    {
        if (! $this->wizard->hasStep($step)) {
            abort(404);
        }

        $data = $this->wizard->data($request);

        if (! $this->wizard->stepCompleted($data, $step - 1) && $step > 1) {
            return redirect()->route('applicant.enrollment.create', [
                'step' => $this->wizard->firstIncompleteStep($data),
            ]);
        }

        $formRequest = $this->stepRequest($step);

        if ($formRequest === null) {
            abort(404);
        }

        $formRequest->validateResolved();

        if ($step === 3) {
            $this->wizard->storeDocuments($request);
        } elseif ($step === 4) {
            $this->wizard->storePaymentProof($request);
        }

        $this->wizard->merge($request, $formRequest->validated());

        return redirect()->route('applicant.enrollment.create', ['step' => $step + 1]);
    }

    /**
     * Final submission of the enrollment application.
     */
    public function submit(EnrollmentSubmitRequest $request): RedirectResponse
    {
        $data = $this->wizard->data($request);

        if (! $this->wizard->stepCompleted($data, 4)) {
            return redirect()->route('applicant.enrollment.create', [
                'step' => $this->wizard->firstIncompleteStep($data),
            ])->with('error', 'Please complete all steps before submitting.');
        }

        $program = TrainingProgram::findOrFail($data['training_program_id']);

        try {
            $enrollment = $this->enrollmentService->submit(
                $request->user(),
                $program,
                array_merge($data, ['remarks' => null]),
                $data['documents'] ?? []
            );
        } catch (\RuntimeException $exception) {
            return redirect()->route('applicant.enrollment.create', ['step' => 2])
                ->with('error', $exception->getMessage());
        }

        if (! empty($data['payment_method'])) {
            $paymentData = [
                'payment_method' => $data['payment_method'],
                'payer_name' => $data['payer_name'],
                'payer_reference' => $data['payer_reference'],
                'amount' => $data['amount'],
                'remarks' => $data['remarks'] ?? null,
            ];

            try {
                $payment = $this->paymentService->submit($enrollment, $request->user(), $paymentData, $data['payment_proof'] ?? null);

                User::notifyAdmins(new NewPaymentSubmitted($payment));
            } catch (\RuntimeException) {
                // Enrollment was created; payment can be submitted later from the dashboard.
                $enrollment->update(['payment_status' => Enrollment::PAYMENT_UNPAID]);
            }
        }

        User::notifyAdmins(new NewEnrollmentSubmitted($enrollment->load('user')));

        $this->wizard->purge($request);
        $this->wizard->forget($request);

        return redirect()->route('applicant.enrollments.confirmation', $enrollment)
            ->with('success', 'Your enrollment application has been submitted successfully.');
    }

    /**
     * Discard the wizard.
     */
    public function cancel(Request $request): RedirectResponse
    {
        $this->wizard->purge($request);
        $this->wizard->forget($request);

        return redirect()->route('applicant.dashboard')
            ->with('info', 'Enrollment application discarded.');
    }

    private function stepRequest(int $step): ?FormRequest
    {
        $class = match ($step) {
            1 => EnrollmentStepOneRequest::class,
            2 => EnrollmentStepTwoRequest::class,
            3 => EnrollmentStepThreeRequest::class,
            4 => EnrollmentStepFourRequest::class,
            default => null,
        };

        if ($class === null) {
            return null;
        }

        $formRequest = app($class);

        return $formRequest instanceof FormRequest ? $formRequest : null;
    }
}
