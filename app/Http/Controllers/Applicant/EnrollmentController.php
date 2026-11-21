<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\ActivityLogger;
use App\Services\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(): View
    {
        $enrollments = Enrollment::with(['program', 'batch', 'requirements.uploadedFile', 'payments.uploadedFile'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(per_page())
            ->withQueryString();

        return view('applicant.enrollments.index', ['enrollments' => $enrollments]);
    }

    public function show(Enrollment $enrollment): View
    {
        $this->authorize('view', $enrollment);

        $enrollment->load(['program.modules', 'batch', 'requirements.uploadedFile', 'payments.uploadedFile', 'payments.verifier', 'user.profile']);

        return view('applicant.enrollments.show', [
            'enrollment' => $enrollment,
            'settings' => app(Settings::class),
        ]);
    }

    public function confirmation(Enrollment $enrollment): View
    {
        $this->authorize('view', $enrollment);

        $enrollment->load(['program', 'batch', 'requirements.uploadedFile', 'payments.uploadedFile', 'user.profile']);

        return view('applicant.enrollments.confirmation', ['enrollment' => $enrollment]);
    }

    /**
     * Printable enrollment confirmation document.
     */
    public function printConfirmation(Enrollment $enrollment): View
    {
        $this->authorize('view', $enrollment);

        $enrollment->load(['program', 'batch', 'payments', 'user.profile']);

        return view('applicant.enrollments.print', ['enrollment' => $enrollment]);
    }

    public function cancel(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $this->authorize('view', $enrollment);

        if (! in_array($enrollment->status, [Enrollment::STATUS_PENDING, Enrollment::STATUS_UNDER_REVIEW, Enrollment::STATUS_WAITLISTED], true)) {
            return redirect()->route('applicant.enrollments.show', $enrollment)
                ->with('error', 'This application can no longer be cancelled online. Please contact the administrator.');
        }

        $enrollment->update([
            'status' => Enrollment::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'enrollment_cancelled',
            "Cancelled enrollment {$enrollment->reference_number}",
            ['enrollment_id' => $enrollment->id]
        );

        return redirect()->route('applicant.enrollments.index')
            ->with('success', "Enrollment application {$enrollment->reference_number} has been cancelled.");
    }
}
