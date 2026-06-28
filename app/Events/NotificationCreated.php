<?php

namespace App\Events;

use App\Models\AppNotification;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Disiarkan ke channel privat pemilik notifikasi saat sebuah AppNotification
 * dibuat, sehingga bel notifikasi bisa diperbarui secara realtime.
 */
class NotificationCreated implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public AppNotification $notification) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('App.Models.User.'.$this->notification->user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'notification.created';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $notification = $this->notification;

        return [
            'id' => $notification->id,
            'title' => $notification->title,
            'body' => $notification->body,
            'url' => $notification->url,
            'iconSvg' => $notification->iconSvg(),
            'created_at' => $notification->created_at->toIso8601String(),
        ];
    }
}
