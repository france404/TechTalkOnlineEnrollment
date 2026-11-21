<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $enrollments = Enrollment::with(['program', 'batch'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $stats = [
            'total' => $enrollments->count(),
            'pending' => $enrollments->whereIn('status', [Enrollment::STATUS_PENDING, Enrollment::STATUS_UNDER_REVIEW])->count(),
            'approved' => $enrollments->where('status', Enrollment::STATUS_APPROVED)->count(),
            'rejected' => $enrollments->where('status', Enrollment::STATUS_REJECTED)->count(),
            'unpaid' => $enrollments->where('payment_status', Enrollment::PAYMENT_UNPAID)->whereNotIn('status', [Enrollment::STATUS_REJECTED, Enrollment::STATUS_CANCELLED])->count(),
            'awaiting_payment_verification' => $enrollments->where('payment_status', Enrollment::PAYMENT_PENDING_VERIFICATION)->count(),
        ];

        $activeEnrollment = $enrollments
            ->sortByDesc('created_at')
            ->first(fn (Enrollment $enrollment) => ! in_array($enrollment->status, [Enrollment::STATUS_REJECTED, Enrollment::STATUS_CANCELLED], true));

        $myBatches = TrainingBatch::query()
            ->whereHas('enrollments', fn ($query) => $query
                ->where('user_id', $user->id)
                ->where('status', Enrollment::STATUS_APPROVED))
            ->with('program')
            ->orderBy('start_date')
            ->get();

        $announcements = Announcement::published()->latest('published_at')->take(5)->get();

        return view('applicant.dashboard', [
            'stats' => $stats,
            'enrollments' => $enrollments->take(5),
            'activeEnrollment' => $activeEnrollment,
            'myBatches' => $myBatches,
            'announcements' => $announcements,
        ]);
    }
}
