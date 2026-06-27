<?php

namespace App\Http\Controllers;

use App\Events\SupportMessageSent;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $ticket = $this->ticketFor($user);

        // Membuka halaman = tandai balasan admin sebagai sudah dibaca user.
        $ticket->messages()
            ->where('is_admin', true)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('support.index', [
            'ticket' => $ticket,
            'messages' => $ticket->messages()->with('sender')->get(),
        ]);
    }

    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $user = auth()->user();
        $ticket = $this->ticketFor($user);

        $message = $ticket->messages()->create([
            'sender_id' => $user->id,
            'is_admin' => false,
            'body' => $validated['body'],
        ]);

        $ticket->forceFill([
            'status' => SupportTicket::STATUS_OPEN,
            'last_message_at' => $message->created_at,
        ])->save();

        $this->notifyAdmins($user, $message);

        broadcast(new SupportMessageSent($message->load('sender')));

        return response()->json([
            'message' => $this->formatMessage($message, $user->id),
        ]);
    }

    public function poll(Request $request): JsonResponse
    {
        $user = auth()->user();
        $ticket = $this->ticketFor($user);
        $afterId = (int) $request->query('after_id', 0);

        $messages = $ticket->messages()
            ->with('sender')
            ->where('id', '>', $afterId)
            ->get();

        $ticket->messages()
            ->where('is_admin', true)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'messages' => $messages->map(fn (SupportMessage $message) => $this->formatMessage($message, $user->id)),
        ]);
    }

    private function ticketFor(User $user): SupportTicket
    {
        return SupportTicket::firstOrCreate(
            ['user_id' => $user->id],
            ['status' => SupportTicket::STATUS_OPEN],
        );
    }

    private function notifyAdmins(User $user, SupportMessage $message): void
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            return;
        }

        $notification = Notification::make()
            ->title('Pesan Customer Service baru')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->body($user->name . ': ' . str($message->body)->limit(80))
            ->actions([
                Action::make('lihat')
                    ->label('Lihat pesan')
                    ->url(route('filament.admin.resources.support-tickets.index'))
                    ->markAsRead(),
            ]);

        // Kirim sinkron supaya bel admin langsung terisi tanpa perlu queue worker
        // (DatabaseNotification Filament implements ShouldQueue).
        foreach ($admins as $admin) {
            $admin->notifyNow($notification->toDatabase());
        }
    }

    private function formatMessage(SupportMessage $message, int $viewerId): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'is_mine' => $message->sender_id === $viewerId,
            'sender_name' => $message->sender->name,
            'sender_avatar_url' => $message->is_admin ? null : $message->sender->avatarUrl(),
            'created_at' => $message->created_at->format('d M, H:i'),
        ];
    }
}
