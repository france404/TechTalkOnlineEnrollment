<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate(per_page())
            ->withQueryString();

        return view('applicant.notifications', ['notifications' => $notifications]);
    }

    public function read(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->first();

        if ($notification === null) {
            abort(404);
        }

        $notification->markAsRead();

        $url = $notification->data['url'] ?? route('applicant.notifications');

        return redirect()->to($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return redirect()->route('applicant.notifications')
            ->with('success', 'All notifications marked as read.');
    }

    /**
     * Training schedules for the signed-in applicant.
     */
    public function schedules(): View
    {
        $user = auth()->user();

        $myBatchIds = Enrollment::where('user_id', $user->id)
            ->where('status', Enrollment::STATUS_APPROVED)
            ->pluck('training_batch_id')
            ->filter();

        $myBatches = TrainingBatch::with('program')
            ->withCount('approvedEnrollments')
            ->whereIn('id', $myBatchIds)
            ->orderBy('start_date')
            ->get();

        $openBatches = TrainingBatch::with('program')
            ->withCount('approvedEnrollments')
            ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
            ->where('is_accepting_enrollments', true)
            ->whereNotIn('id', $myBatchIds)
            ->orderBy('start_date')
            ->get();

        return view('applicant.schedules', [
            'myBatches' => $myBatches,
            'openBatches' => $openBatches,
        ]);
    }
}
