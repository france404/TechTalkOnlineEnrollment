<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Testimonial;
use App\Models\TrainingBatch;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $statusCounts = Enrollment::query()
            ->where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $paymentCounts = Enrollment::query()
            ->where('user_id', $user->id)
            ->whereNotIn('status', [Enrollment::STATUS_REJECTED, Enrollment::STATUS_CANCELLED])
            ->selectRaw('payment_status, COUNT(*) as total')
            ->groupBy('payment_status')
            ->pluck('total', 'payment_status');

        $stats = [
            'pending' => (int) ($statusCounts->get(Enrollment::STATUS_PENDING, 0) + $statusCounts->get(Enrollment::STATUS_UNDER_REVIEW, 0)),
            'approved' => (int) $statusCounts->get(Enrollment::STATUS_APPROVED, 0),
            'rejected' => (int) $statusCounts->get(Enrollment::STATUS_REJECTED, 0),
            'unpaid' => (int) $paymentCounts->get(Enrollment::PAYMENT_UNPAID, 0),
            'awaiting_payment_verification' => (int) Enrollment::query()
                ->where('user_id', $user->id)
                ->where('payment_status', Enrollment::PAYMENT_PENDING_VERIFICATION)
                ->count(),
        ];

        $enrollments = Enrollment::with(['program', 'batch'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $activeEnrollment = Enrollment::with(['program', 'batch'])
            ->where('user_id', $user->id)
            ->whereNotIn('status', [Enrollment::STATUS_REJECTED, Enrollment::STATUS_CANCELLED])
            ->latest()
            ->first();

        $myBatches = TrainingBatch::query()
            ->whereHas('enrollments', fn ($query) => $query
                ->where('user_id', $user->id)
                ->where('status', Enrollment::STATUS_APPROVED))
            ->with('program')
            ->orderBy('start_date')
            ->get();

        $announcements = Announcement::published()->latest('published_at')->take(5)->get();

        $user->loadMissing('testimonial');

        return view('applicant.dashboard', [
            'stats' => $stats,
            'enrollments' => $enrollments,
            'activeEnrollment' => $activeEnrollment,
            'myBatches' => $myBatches,
            'announcements' => $announcements,
            'testimonial' => $user->testimonial,
            'canSubmitTestimonial' => Testimonial::userCanSubmit($user),
        ]);
    }
}
