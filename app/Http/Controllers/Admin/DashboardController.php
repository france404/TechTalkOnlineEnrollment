<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalApplicants = User::where('role', User::ROLE_APPLICANT)->count();

        $statusCounts = Enrollment::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalEnrollments = Enrollment::count();
        $pending = (int) ($statusCounts->get(Enrollment::STATUS_PENDING, 0) + $statusCounts->get(Enrollment::STATUS_UNDER_REVIEW, 0));
        $approved = (int) $statusCounts->get(Enrollment::STATUS_APPROVED, 0);
        $rejected = (int) $statusCounts->get(Enrollment::STATUS_REJECTED, 0);

        $verifiedPayments = Payment::where('status', Payment::STATUS_VERIFIED)->count();
        $totalRevenue = (float) Payment::where('status', Payment::STATUS_VERIFIED)->sum('amount');

        $featuredProgram = TrainingProgram::query()
            ->withCount('slotConsumingEnrollments')
            ->orderByDesc('is_featured')
            ->first();
        $availableSlots = $featuredProgram !== null ? $featuredProgram->remainingSlots() : 0;

        $countsByMonth = Enrollment::query()
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $monthlyLabels = [];
        $monthlyData = [];
        foreach (range(1, 12) as $month) {
            $monthlyLabels[] = now()->startOfYear()->addMonths($month - 1)->format('M');
            $monthlyData[] = (int) $countsByMonth->get($month, $countsByMonth->get((string) $month, 0));
        }

        $recentApplicants = User::where('role', User::ROLE_APPLICANT)
            ->withCount('enrollments')
            ->latest()
            ->take(6)
            ->get();

        $recentPayments = Payment::with(['enrollment.user', 'enrollment.program'])
            ->latest()
            ->take(6)
            ->get();

        $upcomingBatches = TrainingBatch::with(['program'])
            ->withCount('approvedEnrollments')
            ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_applicants' => $totalApplicants,
                'total_enrollments' => $totalEnrollments,
                'pending' => $pending,
                'approved' => $approved,
                'rejected' => $rejected,
                'available_slots' => $availableSlots,
                'verified_payments' => $verifiedPayments,
                'total_revenue' => $totalRevenue,
            ],
            'statusCounts' => $statusCounts,
            'monthlyLabels' => $monthlyLabels,
            'monthlyData' => $monthlyData,
            'recentApplicants' => $recentApplicants,
            'recentPayments' => $recentPayments,
            'upcomingBatches' => $upcomingBatches,
            'pendingPaymentsCount' => Payment::where('status', Payment::STATUS_PENDING_VERIFICATION)->count(),
        ]);
    }
}
