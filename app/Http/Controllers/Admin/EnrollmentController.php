<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollmentStatusUpdateRequest;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Notifications\EnrollmentStatusChanged;
use App\Services\ActivityLogger;
use App\Services\SlotManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Enrollment::with(['user', 'program', 'batch']);

        $this->applyStatusFilter($query, $request->query('status'));

        if ($paymentStatus = $request->query('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($programId = $request->query('program')) {
            $query->where('training_program_id', $programId);
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', Carbon::parse($from));
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', Carbon::parse($to));
        }

        $enrollments = $query->latest()
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'programs' => TrainingProgram::orderBy('title')->get(),
        ]);
    }

    public function show(Enrollment $enrollment): View
    {
        $enrollment->load(['user.profile', 'program', 'batch', 'requirements.uploadedFile', 'payments.uploadedFile', 'payments.verifier']);

        $batches = TrainingBatch::where('training_program_id', $enrollment->training_program_id)
            ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
            ->withCount('approvedEnrollments')
            ->orderBy('start_date')
            ->get();

        return view('admin.enrollments.show', [
            'enrollment' => $enrollment,
            'batches' => $batches,
        ]);
    }

    public function updateStatus(EnrollmentStatusUpdateRequest $request, Enrollment $enrollment, SlotManager $slotManager): RedirectResponse
    {
        $validated = $request->validated();
        $previousStatus = $enrollment->status;
        $newStatus = $validated['status'];

        if ($newStatus === Enrollment::STATUS_APPROVED && ! empty($validated['training_batch_id'])) {
            $batch = TrainingBatch::findOrFail($validated['training_batch_id']);
            $check = $slotManager->validateBatch($batch, $enrollment->program);

            if (! $check['ok']) {
                return redirect()->route('admin.enrollments.show', $enrollment)
                    ->with('error', $check['message']);
            }
        }

        $updates = [
            'status' => $newStatus,
            'admin_remarks' => $validated['admin_remarks'] ?? $enrollment->admin_remarks,
        ];

        if ($newStatus === Enrollment::STATUS_UNDER_REVIEW) {
            $updates['reviewed_at'] = now();
            $updates['reviewed_by'] = $request->user()->id;
        }

        if ($newStatus === Enrollment::STATUS_APPROVED) {
            $updates['approved_at'] = now();
            $updates['reviewed_by'] = $request->user()->id;
            $updates['training_batch_id'] = $validated['training_batch_id'] ?? $enrollment->training_batch_id;
        }

        if ($newStatus === Enrollment::STATUS_REJECTED) {
            $updates['rejected_at'] = now();
            $updates['reviewed_by'] = $request->user()->id;
        }

        if ($newStatus === Enrollment::STATUS_CANCELLED) {
            $updates['cancelled_at'] = now();
        }

        if (in_array($newStatus, [Enrollment::STATUS_PENDING], true)) {
            $updates['reviewed_at'] = null;
            $updates['reviewed_by'] = null;
            $updates['approved_at'] = null;
            $updates['rejected_at'] = null;
        }

        $enrollment->update($updates);
        $enrollment->refresh()->load('program');

        app(ActivityLogger::class)->log(
            $request->user(),
            'enrollment_status_updated',
            "Updated enrollment {$enrollment->reference_number} from {$previousStatus} to {$newStatus}",
            ['enrollment_id' => $enrollment->id, 'previous' => $previousStatus, 'new' => $newStatus],
            $enrollment
        );

        // Notify the applicant about the status change.
        $enrollment->user->notify(new EnrollmentStatusChanged($enrollment, $previousStatus));

        return redirect()->route('admin.enrollments.show', $enrollment)
            ->with('success', "Enrollment {$enrollment->reference_number} status updated to {$enrollment->statusLabel()}.");
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Enrollment::with(['user', 'program', 'batch']);

        $this->applyStatusFilter($query, $request->query('status'));

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', Carbon::parse($from));
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', Carbon::parse($to));
        }

        $enrollments = $query->orderByDesc('created_at')->get();

        return response()->streamDownload(function () use ($enrollments): void {
            $out = fopen('php://output', 'w');

            // UTF-8 BOM so spreadsheet apps auto-detect the encoding.
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Reference', 'Applicant', 'Email', 'Program', 'Batch', 'Type', 'Status', 'Payment Status', 'Fee', 'Submitted At']);

            foreach ($enrollments as $enrollment) {
                fputcsv($out, [
                    $enrollment->reference_number,
                    $enrollment->user->full_name,
                    $enrollment->user->email,
                    $enrollment->program->title,
                    $enrollment->batch?->name,
                    $enrollment->enrollment_type,
                    $enrollment->statusLabel(),
                    $enrollment->paymentStatusLabel(),
                    $enrollment->fee_amount,
                    $enrollment->submitted_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($out);
        }, 'techtalk-enrollments-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * @param  Builder<Enrollment>  $query
     */
    private function applyStatusFilter($query, mixed $status): void
    {
        if ($status === null || $status === '') {
            return;
        }

        $statuses = is_array($status)
            ? $status
            : array_map('trim', explode(',', (string) $status));

        $statuses = array_values(array_intersect(
            array_filter($statuses, fn ($value): bool => is_string($value) && $value !== ''),
            Enrollment::STATUSES
        ));

        if (count($statuses) === 1) {
            $query->where('status', $statuses[0]);

            return;
        }

        if (count($statuses) > 1) {
            $query->whereIn('status', $statuses);
        }
    }
}
