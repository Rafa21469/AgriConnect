<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Menyalakan bel notifikasi penerima saat ada chat baru, walau mereka sedang
 * tidak membuka percakapan tersebut. Sengaja tidak membuat baris AppNotification
 * karena chat yang belum dibaca sudah dihitung lewat unread messages; ini hanya
 * sinyal transien agar badge bel ikut naik secara realtime.
 *
 * Memakai broadcastAs 'notification.created' agar listener bel yang sudah ada
 * langsung menanganinya tanpa perubahan.
 */
class ChatBellNotification implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * @param  array<int, int>  $recipientIds
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public array $recipientIds,
        public array $payload,
    ) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return array_map(
            fn (int $id) => new PrivateChannel('App.Models.User.'.$id),
            $this->recipientIds,
        );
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
        return $this->payload;
    }
}
