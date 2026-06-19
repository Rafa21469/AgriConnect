<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $notifications = $user->appNotifications()->latest()->paginate(20);

        // Opening the inbox clears the order/activity badge.
        $user->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('notifications.index', [
            'notifications' => $notifications,
            'messages' => $user->recentUnreadMessages(),
        ]);
    }

    /**
     * Mark a single notification as read, then send the user to its target.
     */
    public function read(AppNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        return redirect($notification->url ?? route('notifications.index'));
    }
}
