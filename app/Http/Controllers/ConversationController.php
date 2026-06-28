<?php

namespace App\Http\Controllers;

use App\Events\ChatBellNotification;
use App\Events\MessageDeleted;
use App\Events\MessageSent;
use App\Models\AppNotification;
use App\Models\Conversation;
use App\Models\ConversationBlock;
use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\MemberReport;
use App\Models\Message;
use App\Models\User;
use App\Services\ChatEligibilityService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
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

        $conversations->each(function (Conversation $conversation) use ($user) {
            $conversation->unread_count = $conversation->unreadCountFor($user);
        });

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
        $user = auth()->user();

        // Anggota yang dikeluarkan admin mendapat halaman ramah, bukan 403 mentah.
        if ($conversation->isGroup() && $conversation->blocks()->where('user_id', $user->id)->exists()) {
            return view('chat.blocked', ['conversation' => $conversation]);
        }

        $this->authorize('view', $conversation);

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

        $groupReadState = $this->groupReadState($conversation, $user);
        $conversation->load(['pinnedMessage.sender', 'pinnedBy']);

        $canManageGroup = $conversation->isGroup() && $conversation->isGroupAdmin($user);

        return view('chat.show', [
            'conversation' => $conversation,
            'otherParticipant' => $otherParticipant,
            'messages' => $conversation->messages()->with('sender')->get(),
            'groupReads' => $groupReadState['reads'],
            'groupTotalOthers' => $groupReadState['total_others'],
            'pinnedMessage' => $this->formatPinned($conversation),
            'canPin' => $this->canManagePins($conversation, $user),
            'canManageGroup' => $canManageGroup,
            'addableUsers' => $canManageGroup ? $this->eligiblePetaniToAdd($conversation) : collect(),
        ]);
    }

    /**
     * Ringkasan status baca peserta lain pada grup: daftar waktu last_read_at
     * (ISO) tiap peserta yang sudah membaca, plus total peserta lain. Klien
     * memakai ini untuk menghitung "Dibaca oleh N" per pesan. Untuk percakapan
     * privat mengembalikan nilai kosong.
     *
     * @return array{reads: array<int, string>, total_others: int}
     */
    private function groupReadState(Conversation $conversation, User $user): array
    {
        if (! $conversation->isGroup()) {
            return ['reads' => [], 'total_others' => 0];
        }

        $others = $conversation->participants()
            ->where('users.id', '!=', $user->id)
            ->get();

        $reads = $others
            ->pluck('pivot.last_read_at')
            ->filter()
            ->map(fn ($timestamp) => \Illuminate\Support\Carbon::parse($timestamp)->toIso8601String())
            ->values()
            ->all();

        return ['reads' => $reads, 'total_others' => $others->count()];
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

        $groupReadState = $this->groupReadState($conversation, $user);

        return response()->json([
            'synced_at' => now()->toIso8601String(),
            'messages' => $messages->map(fn (Message $message) => $this->formatMessage($message, $user)),
            'group_reads' => $groupReadState['reads'],
            'group_total_others' => $groupReadState['total_others'],
            'pinned' => $this->formatPinned($conversation),
        ]);
    }

    public function pin(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();

        abort_unless($this->canManagePins($conversation, $user), 403);
        abort_unless($message->conversation_id === $conversation->id, 404);
        abort_if($message->isSystem(), 422, 'Pesan sistem tidak bisa dipin.');

        $conversation->forceFill([
            'pinned_message_id' => $message->id,
            'pinned_by_id' => $user->id,
        ])->save();

        $conversation->load(['pinnedMessage.sender', 'pinnedBy']);

        return response()->json(['pinned' => $this->formatPinned($conversation)]);
    }

    public function unpin(Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();

        abort_unless($this->canManagePins($conversation, $user), 403);

        $conversation->forceFill([
            'pinned_message_id' => null,
            'pinned_by_id' => null,
        ])->save();

        return response()->json(['pinned' => null]);
    }

    public function settings(Conversation $conversation): View
    {
        $this->authorize('view', $conversation);
        abort_unless($conversation->isGroup(), 404);

        $user = auth()->user();
        $conversation->load(['participants', 'blocks.user', 'blocks.blockedBy']);

        $attachments = $conversation->messages()
            ->whereNotNull('attachment_path')
            ->with('sender')
            ->latest()
            ->get();

        $media = $attachments->filter(fn (Message $message) => $message->attachmentIsImage())->values();
        $docs = $attachments->reject(fn (Message $message) => $message->attachmentIsImage())->values();

        // Tautan: ambil semua URL dari body pesan pengguna.
        $links = $conversation->messages()
            ->where('type', Message::TYPE_USER)
            ->where('body', 'like', '%http%')
            ->with('sender')
            ->latest()
            ->get()
            ->flatMap(function (Message $message) {
                preg_match_all('#https?://[^\s]+#i', (string) $message->body, $matches);

                return collect($matches[0])->map(fn ($url) => [
                    'url' => $url,
                    'sender' => $message->sender?->name,
                    'at' => $message->created_at,
                ]);
            })
            ->values();

        return view('chat.settings', [
            'conversation' => $conversation,
            'isAdmin' => $conversation->isGroupAdmin($user),
            'media' => $media,
            'docs' => $docs,
            'links' => $links,
        ]);
    }

    public function updatePhoto(Conversation $conversation, Request $request): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $user = auth()->user();
        abort_unless($conversation->isGroup() && $conversation->isGroupAdmin($user), 403);

        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:5120'],
        ]);

        if ($conversation->photo_path) {
            Storage::disk('s3')->delete($conversation->photo_path);
        }

        $conversation->forceFill([
            'photo_path' => $request->file('photo')->store('group-photos', 's3'),
        ])->save();

        return back()->with('success', 'Foto grup diperbarui.');
    }

    public function toggleAdmin(Conversation $conversation, User $user): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $actor = auth()->user();
        abort_unless($conversation->isGroup() && $conversation->isGroupAdmin($actor), 403);

        $participant = $conversation->participants()->where('users.id', $user->id)->first();
        abort_unless($participant, 404);

        $newValue = ! (bool) $participant->pivot->is_admin;
        $conversation->participants()->updateExistingPivot($user->id, ['is_admin' => $newValue]);

        return back()->with('success', $newValue
            ? $user->name . ' kini menjadi admin grup.'
            : 'Status admin ' . $user->name . ' dicabut.');
    }

    public function blockMember(Conversation $conversation, User $user): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $actor = auth()->user();
        abort_unless($conversation->isGroup() && $conversation->isGroupAdmin($actor), 403);
        abort_if($user->is($actor), 422, 'Tidak bisa mengeluarkan diri sendiri.');
        abort_if($conversation->isGroupAdmin($user), 422, 'Tidak bisa mengeluarkan sesama admin.');

        ConversationBlock::firstOrCreate(
            ['conversation_id' => $conversation->id, 'user_id' => $user->id],
            ['blocked_by_id' => $actor->id],
        );

        $conversation->participants()->detach($user->id);

        AppNotification::record(
            $user->id,
            AppNotification::TYPE_GROUP_REMOVED,
            'Anda dikeluarkan dari grup ' . $conversation->name,
            'Admin grup mengeluarkan Anda dari grup chat ' . $conversation->name . '.',
            route('chat.index'),
        );

        return back()->with('success', $user->name . ' dikeluarkan dari grup.');
    }

    public function unblockMember(Conversation $conversation, User $user): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $actor = auth()->user();
        abort_unless($conversation->isGroup() && $conversation->isGroupAdmin($actor), 403);

        $conversation->blocks()->where('user_id', $user->id)->delete();

        // Tarik kembali ke grup bila ia masih anggota gapoktan.
        if ($conversation->context_type === Conversation::CONTEXT_GAPOKTAN && $conversation->gapoktan) {
            $conversation->gapoktan->ensureGroupConversation();
        }

        return back()->with('success', 'Blokir ' . $user->name . ' dibuka.');
    }

    public function addParticipant(Conversation $conversation, User $user): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $actor = auth()->user();
        abort_unless($conversation->isGroup() && $conversation->isGroupAdmin($actor), 403);
        abort_unless($conversation->context_type === Conversation::CONTEXT_GAPOKTAN && $conversation->gapoktan, 422);

        $gapoktan = $conversation->gapoktan;

        abort_unless($user->isPetani(), 422, 'Hanya akun petani yang bisa ditambahkan.');
        abort_unless(
            $user->provinsi === $gapoktan->provinsi
                && $user->kabupaten_kota === $gapoktan->kabupaten_kota
                && $user->kecamatan === $gapoktan->kecamatan,
            422,
            'Petani ini tidak berada di wilayah gapoktan.'
        );

        // Buka blokir bila ada, lalu jadikan anggota gapoktan approved.
        $conversation->blocks()->where('user_id', $user->id)->delete();

        $member = $gapoktan->members()->firstOrCreate(
            ['user_id' => $user->id],
            ['role' => GapoktanMember::ROLE_ANGGOTA, 'status' => GapoktanMember::STATUS_APPROVED],
        );

        if ($member->status !== GapoktanMember::STATUS_APPROVED) {
            $member->update(['status' => GapoktanMember::STATUS_APPROVED]);
        }

        $gapoktan->ensureGroupConversation();
        $gapoktan->postSystemMessage($user->name . ' ditambahkan ke grup oleh ' . $actor->name . '.');

        AppNotification::record(
            $user->id,
            AppNotification::TYPE_GAPOKTAN_MEMBER_ADDED,
            'Anda ditambahkan ke grup ' . $conversation->name,
            $actor->name . ' menambahkan Anda ke grup ' . $conversation->name . '.',
            route('chat.show', $conversation),
        );

        return back()->with('success', $user->name . ' ditambahkan ke grup.');
    }

    /**
     * Akun petani di wilayah gapoktan yang belum ada di grup (untuk modal
     * "Tambah anggota"). Mengembalikan koleksi kosong bila bukan grup gapoktan.
     *
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function eligiblePetaniToAdd(Conversation $conversation): \Illuminate\Support\Collection
    {
        if ($conversation->context_type !== Conversation::CONTEXT_GAPOKTAN || ! $conversation->gapoktan) {
            return collect();
        }

        $gapoktan = $conversation->gapoktan;
        $participantIds = $conversation->participants->pluck('id')->all();

        return User::where('role', 'petani')
            ->where('provinsi', $gapoktan->provinsi)
            ->where('kabupaten_kota', $gapoktan->kabupaten_kota)
            ->where('kecamatan', $gapoktan->kecamatan)
            ->whereNotIn('id', $participantIds)
            ->orderBy('name')
            ->get();
    }

    public function reportMember(Conversation $conversation, User $user, Request $request): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $actor = auth()->user();
        abort_unless($conversation->isGroup(), 404);
        abort_if($user->is($actor), 422, 'Tidak bisa melaporkan diri sendiri.');

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $report = MemberReport::create([
            'conversation_id' => $conversation->id,
            'reported_user_id' => $user->id,
            'reporter_id' => $actor->id,
            'reason' => $validated['reason'],
            'status' => MemberReport::STATUS_OPEN,
        ]);

        $this->notifyAdminsOfReport($conversation, $actor, $user, $report);

        return back()->with('success', 'Laporan terkirim ke admin platform.');
    }

    /**
     * Beri tahu semua admin platform (bel Filament) bahwa ada laporan anggota baru.
     */
    private function notifyAdminsOfReport(Conversation $conversation, User $reporter, User $reported, MemberReport $report): void
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            return;
        }

        $notification = Notification::make()
            ->title('Laporan anggota baru')
            ->icon('heroicon-o-flag')
            ->body($reporter->name . ' melaporkan ' . $reported->name . ' di grup ' . $conversation->name . ': ' . str($report->reason)->limit(80))
            ->actions([
                Action::make('lihat')
                    ->label('Lihat laporan')
                    ->url(route('filament.admin.resources.member-reports.index'))
                    ->markAsRead(),
            ]);

        // Kirim sinkron agar bel admin langsung terisi tanpa perlu queue worker.
        foreach ($admins as $admin) {
            $admin->notifyNow($notification->toDatabase());
        }
    }

    /**
     * Pin pengumuman hanya boleh dikelola ketua gapoktan pada grup gapoktan.
     */
    private function canManagePins(Conversation $conversation, User $user): bool
    {
        if (! $conversation->isGroup() || $conversation->context_type !== Conversation::CONTEXT_GAPOKTAN) {
            return false;
        }

        $gapoktan = $conversation->gapoktan;

        return $gapoktan !== null && (int) $gapoktan->ketua_id === (int) $user->id;
    }

    /**
     * @return array{id: int, body: string, sender_name: ?string, pinned_by_name: ?string}|null
     */
    private function formatPinned(Conversation $conversation): ?array
    {
        $message = $conversation->pinnedMessage;

        if (! $message) {
            return null;
        }

        return [
            'id' => $message->id,
            'body' => trim((string) $message->body) !== '' ? $message->body : 'Foto',
            'sender_name' => $message->sender?->name,
            'pinned_by_name' => $conversation->pinnedBy?->name,
        ];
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
            'attachment' => ['nullable', 'file', 'mimes:jpeg,jpg,png,pdf,doc,docx', 'max:5120'],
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

        broadcast(new MessageSent($message->load('sender')));
        $this->notifyRecipients($conversation, $user, $message);

        return response()->json([
            'message' => $this->formatMessage($message, $user),
        ]);
    }

    /**
     * Nyalakan bel notifikasi semua peserta lain agar tahu ada chat baru
     * meski mereka sedang tidak membuka percakapan ini.
     */
    private function notifyRecipients(Conversation $conversation, User $sender, Message $message): void
    {
        $recipientIds = $conversation->isGroup()
            ? $conversation->participants()->where('users.id', '!=', $sender->id)->pluck('users.id')->all()
            : [$conversation->otherParticipant($sender)->id];

        if (empty($recipientIds)) {
            return;
        }

        $preview = trim((string) $message->body) !== '' ? $message->body : 'Foto';

        $chatIcon = resource_path('icons/message-circle-more.svg');

        broadcast(new ChatBellNotification($recipientIds, [
            'title' => $conversation->isGroup() ? $conversation->name : $sender->name,
            'body' => $conversation->isGroup() ? $sender->name.': '.$preview : $preview,
            'url' => route('chat.show', $conversation),
            'iconSvg' => is_file($chatIcon) ? file_get_contents($chatIcon) : '',
        ]));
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

        broadcast(new MessageSent($message->load('sender')));

        return response()->json([
            'message' => $this->formatMessage($message, $user),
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

        broadcast(new MessageDeleted($conversation->id, $messageId));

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
            'sender_name' => $message->sender?->name,
            'sender_avatar_url' => $message->sender?->avatarUrl(),
            'sender_is_admin' => $message->sender_id
                ? in_array($message->sender_id, $this->groupAdminIdsFor($message->conversation_id), true)
                : false,
            'type' => $message->type,
            'body' => $message->body,
            'attachment_url' => $message->attachmentUrl(),
            'attachment_is_image' => $message->attachmentIsImage(),
            'attachment_name' => $message->attachmentName(),
            'edited_at' => $message->edited_at?->toIso8601String(),
            'read_at' => $message->read_at?->toIso8601String(),
            'created_at' => $message->created_at->toIso8601String(),
            'is_mine' => $message->sender_id === $viewer->id,
        ];
    }

    /** @var array<int, array<int, int>> cache id admin per conversation */
    private array $groupAdminIdsCache = [];

    /**
     * @return array<int, int>
     */
    private function groupAdminIdsFor(int $conversationId): array
    {
        if (! array_key_exists($conversationId, $this->groupAdminIdsCache)) {
            $this->groupAdminIdsCache[$conversationId] = \Illuminate\Support\Facades\DB::table('conversation_participants')
                ->where('conversation_id', $conversationId)
                ->where('is_admin', true)
                ->pluck('user_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        return $this->groupAdminIdsCache[$conversationId];
    }
}
