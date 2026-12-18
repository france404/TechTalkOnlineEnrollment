<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\TrainingBatch;
use App\Support\NotificationRedirect;
use App\Support\SidebarBadges;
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
        $user = $request->user();
        $notification = $user->notifications()->where('id', $id)->first();

        if ($notification === null) {
            abort(404);
        }

        $notification->markAsRead();
        SidebarBadges::forgetUnreadCount($user->id);

        return redirect()->to(NotificationRedirect::to(
            $notification->data['url'] ?? null,
            route('applicant.notifications', [], false),
        ));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->load('unreadNotifications');
        $user->unreadNotifications->markAsRead();
        SidebarBadges::forgetUnreadCount($user->id);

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

        $myBatches = TrainingBatch::query()
            ->select([
                'id',
                'training_program_id',
                'code',
                'name',
                'start_date',
                'end_date',
                'schedule',
                'venue',
                'capacity',
                'status',
                'is_accepting_enrollments',
            ])
            ->with('program:id,title')
            ->withCount('approvedEnrollments')
            ->whereIn('id', $myBatchIds)
            ->orderBy('start_date')
            ->get();

        $openBatches = TrainingBatch::query()
            ->select([
                'id',
                'training_program_id',
                'code',
                'name',
                'start_date',
                'end_date',
                'schedule',
                'venue',
                'capacity',
                'status',
                'is_accepting_enrollments',
            ])
            ->with('program:id,title')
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
