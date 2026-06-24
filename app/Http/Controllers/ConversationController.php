<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\Message;
use App\Models\User;
use App\Services\ChatEligibilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ConversationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $conversations = Conversation::query()
            ->involving($user)
            ->with(['userOne', 'userTwo', 'latestMessage'])
            ->withCount('participants')
            ->orderByRaw('coalesce(last_message_at, created_at) desc')
            ->get();

        return view('chat.index', [
            'conversations' => $conversations,
        ]);
    }

    public function store(Request $request, ChatEligibilityService $eligibility): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $user = auth()->user();
        $target = User::findOrFail($validated['user_id']);

        if ($user->is($target) || ! $eligibility->canChat($user, $target)) {
            return back()->withErrors(['user_id' => 'Anda tidak bisa memulai percakapan dengan user ini.']);
        }

        $conversation = Conversation::startBetween($user, $target);

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();

        if ($conversation->isGroup()) {
            $conversation->load(['participants']);
            $conversation->participants()->updateExistingPivot($user->id, ['last_read_at' => now()]);
            $otherParticipant = null;
        } else {
            $conversation->load(['userOne', 'userTwo']);
            $conversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
            $otherParticipant = $conversation->otherParticipant($user);
        }

        return view('chat.show', [
            'conversation' => $conversation,
            'otherParticipant' => $otherParticipant,
            'messages' => $conversation->messages()->with('sender')->get(),
        ]);
    }

    public function poll(Conversation $conversation, Request $request): JsonResponse
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();
        $afterId = (int) $request->query('after_id', 0);
        $since = $request->query('since');

        $messages = $conversation->messages()
            ->with('sender')
            ->where(function ($query) use ($afterId, $since) {
                $query->where('id', '>', $afterId);

                if ($since) {
                    $query->orWhere('updated_at', '>', $since);
                }
            })
            ->get();

        if ($conversation->isGroup()) {
            $conversation->participants()->updateExistingPivot($user->id, ['last_read_at' => now()]);
        } else {
            $conversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return response()->json([
            'synced_at' => now()->toIso8601String(),
            'messages' => $messages->map(fn (Message $message) => $this->formatMessage($message, $user)),
        ]);
    }

    public function openGapoktanGroup(Gapoktan $gapoktan): RedirectResponse
    {
        $isApprovedMember = $gapoktan->members()
            ->where('user_id', auth()->id())
            ->where('status', GapoktanMember::STATUS_APPROVED)
            ->exists();

        abort_unless($isApprovedMember, 403);

        $conversation = $gapoktan->ensureGroupConversation();

        return redirect()->route('chat.show', $conversation);
    }

    public function sendMessage(Conversation $conversation, Request $request): JsonResponse
    {
        $this->authorize('view', $conversation);

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        abort_if(empty($validated['body']) && ! $request->hasFile('attachment'), 422, 'Pesan tidak boleh kosong.');

        $user = auth()->user();

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('chat-attachments', 's3')
            : null;

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body' => $validated['body'] ?? '',
            'attachment_path' => $attachmentPath,
        ]);

        $conversation->forceFill(['last_message_at' => $message->created_at])->save();

        return response()->json([
            'message' => $this->formatMessage($message->load('sender'), $user),
        ]);
    }

    public function updateMessage(Conversation $conversation, Message $message, Request $request): JsonResponse
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();

        abort_unless($message->conversation_id === $conversation->id, 404);
        abort_unless($message->sender_id === $user->id, 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message->update([
            'body' => $validated['body'],
            'edited_at' => now(),
        ]);

        return response()->json([
            'message' => $this->formatMessage($message->load('sender'), $user),
        ]);
    }

    public function destroyMessage(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();

        abort_unless($message->conversation_id === $conversation->id, 404);
        abort_unless($message->sender_id === $user->id, 403);

        $messageId = $message->id;

        if ($message->attachment_path) {
            Storage::disk('s3')->delete($message->attachment_path);
        }

        $message->delete();

        return response()->json([
            'deleted_id' => $messageId,
        ]);
    }

    public function attachment(Conversation $conversation, Message $message): StreamedResponse
    {
        $this->authorize('view', $conversation);

        abort_unless($message->conversation_id === $conversation->id, 404);
        abort_if(
            blank($message->attachment_path) || ! Storage::disk('s3')->exists($message->attachment_path),
            404
        );

        return Storage::disk('s3')->response($message->attachment_path);
    }

    private function formatMessage(Message $message, User $viewer): array
    {
        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender->name,
            'sender_avatar_url' => $message->sender->avatarUrl(),
            'body' => $message->body,
            'attachment_url' => $message->attachmentUrl(),
            'edited_at' => $message->edited_at?->toIso8601String(),
            'created_at' => $message->created_at->toIso8601String(),
            'is_mine' => $message->sender_id === $viewer->id,
        ];
    }
}
