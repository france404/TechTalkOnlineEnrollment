<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

        return view('admin.notifications', ['notifications' => $notifications]);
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

        $url = $notification->data['url'] ?? route('admin.notifications');

        return redirect()->to($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->load('unreadNotifications');
        $user->unreadNotifications->markAsRead();
        SidebarBadges::forgetUnreadCount($user->id);

        return redirect()->route('admin.notifications')
            ->with('success', 'All notifications marked as read.');
    }
}
