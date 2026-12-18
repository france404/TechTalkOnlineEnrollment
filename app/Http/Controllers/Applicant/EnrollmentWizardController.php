<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollmentStepOneRequest;
use App\Http\Requests\EnrollmentStepTwoRequest;
use App\Http\Requests\EnrollmentSubmitRequest;
use App\Models\TrainingLocation;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Notifications\NewEnrollmentSubmitted;
use App\Services\EnrollmentService;
use App\Services\EnrollmentWizard;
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
            'trainingLocations' => TrainingLocation::activeOptions(),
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

        $this->wizard->merge($request, $formRequest->validated());

        if ($step === 1 || $step === 2) {
            $stored = $this->wizard->data($request);
            unset(
                $stored['emergency_contact_person'],
                $stored['emergency_contact_number'],
                $stored['technician_knowledge'],
                $stored['previous_repair_experience'],
                $stored['occupation'],
                $stored['training_location_id'],
            );
            $request->session()->put(EnrollmentWizard::SESSION_KEY, $stored);
        }

        return redirect()->route('applicant.enrollment.create', ['step' => $step + 1]);
    }

    /**
     * Final submission of the enrollment application.
     */
    public function submit(EnrollmentSubmitRequest $request): RedirectResponse
    {
        $data = $this->wizard->data($request);

        if (! $this->wizard->stepCompleted($data, 2)) {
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
            default => null,
        };

        if ($class === null) {
            return null;
        }

        $formRequest = app($class);

        return $formRequest instanceof FormRequest ? $formRequest : null;
    }
}
