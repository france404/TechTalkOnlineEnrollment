<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\TrainingBatch;
use App\Models\User;
use App\Support\SqlDate;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AdminReport
{
    /**
     * @return array{0: list<string>, 1: Collection<int, array<int, mixed>>}
     */
    public function rows(string $type, Carbon $from, Carbon $to): array
    {
        return match ($type) {
            'enrollments' => $this->enrollmentRows($from, $to),
            'payments' => $this->paymentRows($from, $to),
            'batches' => $this->batchRows(),
            'monthly' => $this->monthlyRows($from, $to),
            default => $this->applicantRows($from, $to),
        };
    }

    /**
     * @return array{0: list<string>, 1: Collection<int, array<int, mixed>>}
     */
    private function applicantRows(Carbon $from, Carbon $to): array
    {
        $rows = User::where('role', User::ROLE_APPLICANT)
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->withCount('enrollments')
            ->orderBy('last_name')
            ->get()
            ->map(fn (User $user): array => [
                $user->id,
                $user->full_name,
                $user->email,
                $user->contact_number,
                $user->enrollments_count,
                $user->created_at?->format('Y-m-d'),
            ]);

        return [
            ['ID', 'Name', 'Email', 'Contact', 'Enrollments', 'Registered'],
            $rows,
        ];
    }

    /**
     * @return array{0: list<string>, 1: Collection<int, array<int, mixed>>}
     */
    private function enrollmentRows(Carbon $from, Carbon $to): array
    {
        $rows = Enrollment::with(['user', 'program', 'batch'])
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Enrollment $enrollment): array => [
                $enrollment->reference_number,
                $enrollment->user->full_name,
                $enrollment->program->title,
                $enrollment->batch?->name,
                $enrollment->enrollment_type,
                $enrollment->statusLabel(),
                $enrollment->paymentStatusLabel(),
                $enrollment->fee_amount,
                $enrollment->created_at?->format('Y-m-d'),
            ]);

        return [
            ['Reference', 'Applicant', 'Program', 'Batch', 'Type', 'Status', 'Payment', 'Fee', 'Date'],
            $rows,
        ];
    }

    /**
     * @return array{0: list<string>, 1: Collection<int, array<int, mixed>>}
     */
    private function paymentRows(Carbon $from, Carbon $to): array
    {
        $rows = Payment::with(['enrollment.user', 'enrollment.program'])
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Payment $payment): array => [
                $payment->reference_number,
                $payment->enrollment->reference_number,
                $payment->enrollment->user->full_name,
                $payment->enrollment->program->title,
                $payment->payment_method,
                $payment->amount,
                $payment->statusLabel(),
                $payment->created_at?->format('Y-m-d'),
            ]);

        return [
            ['Payment Ref', 'Enrollment Ref', 'Applicant', 'Program', 'Method', 'Amount', 'Status', 'Date'],
            $rows,
        ];
    }

    /**
     * @return array{0: list<string>, 1: Collection<int, array<int, mixed>>}
     */
    private function batchRows(): array
    {
        $rows = TrainingBatch::with('program')
            ->withCount('approvedEnrollments')
            ->orderBy('start_date')
            ->get()
            ->map(fn (TrainingBatch $batch): array => [
                $batch->code,
                $batch->name,
                $batch->program->title,
                $batch->schedule_range,
                $batch->venue,
                $batch->enrolledCount(),
                $batch->capacity,
                $batch->status,
            ]);

        return [
            ['Code', 'Batch', 'Program', 'Schedule', 'Venue', 'Enrolled', 'Capacity', 'Status'],
            $rows,
        ];
    }

    /**
     * @return array{0: list<string>, 1: Collection<int, array<int, mixed>>}
     */
    private function monthlyRows(Carbon $from, Carbon $to): array
    {
        $rangeStart = $from->copy()->startOfMonth()->startOfDay();
        $rangeEnd = $to->copy()->endOfMonth()->endOfDay();

        $enrollmentStats = Enrollment::query()
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->selectRaw(SqlDate::year('created_at').' as year')
            ->selectRaw(SqlDate::month('created_at').' as month')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as approved', [Enrollment::STATUS_APPROVED])
            ->groupByRaw(SqlDate::year('created_at').', '.SqlDate::month('created_at'))
            ->get()
            ->keyBy(fn ($row): string => sprintf('%04d-%02d', (int) $row->year, (int) $row->month));

        $revenueByMonth = Payment::query()
            ->where('status', Payment::STATUS_VERIFIED)
            ->whereBetween('created_at', [$rangeStart, $rangeEnd])
            ->selectRaw(SqlDate::year('created_at').' as year')
            ->selectRaw(SqlDate::month('created_at').' as month')
            ->selectRaw('SUM(amount) as revenue')
            ->groupByRaw(SqlDate::year('created_at').', '.SqlDate::month('created_at'))
            ->get()
            ->keyBy(fn ($row): string => sprintf('%04d-%02d', (int) $row->year, (int) $row->month));

        $rows = collect();
        $cursor = $from->copy()->startOfMonth();
        $end = $to->copy()->startOfMonth();

        while ($cursor->lte($end)) {
            $key = $cursor->format('Y-m');
            $enrollment = $enrollmentStats->get($key);
            $revenue = $revenueByMonth->get($key);

            $rows->push([
                $cursor->format('F Y'),
                (int) ($enrollment->total ?? 0),
                (int) ($enrollment->approved ?? 0),
                (float) ($revenue->revenue ?? 0),
            ]);

            $cursor->addMonth();
        }

        return [
            ['Month', 'Total Enrollments', 'Approved', 'Verified Revenue'],
            $rows,
        ];
    }
}
