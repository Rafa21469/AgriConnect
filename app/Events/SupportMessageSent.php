<?php

namespace App\Events;

use App\Models\SupportMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Disiarkan saat ada pesan baru di sebuah tiket Customer Service (dari user
 * maupun admin). Penerima menentukan sendiri apakah pesan ini miliknya
 * (is_mine) berdasarkan sender_id, dan klien melakukan dedup berdasarkan id.
 */
class SupportMessageSent implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public SupportMessage $message)
    {
        $this->message->loadMissing('sender');
    }

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('support-ticket.'.$this->message->support_ticket_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'support.message';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $message = $this->message;

        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'is_admin' => $message->is_admin,
            'body' => $message->body,
            'sender_name' => $message->sender->name,
            'sender_avatar_url' => $message->is_admin ? null : $message->sender->avatarUrl(),
            'created_at' => $message->created_at->format('d M, H:i'),
        ];
    }
}
