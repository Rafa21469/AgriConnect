<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-slate-100" x-data="{ groupMenu: false, addOpen: false }">
                    <a href="{{ route('chat.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-slate-500">← Kembali ke Chat</a>
                    @if ($conversation->isGroup())
                        <div class="mt-3 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('chat.settings', $conversation) }}" class="group inline-flex items-center gap-2 transition hover:text-emerald-600">
                                    @php $groupPhotoUrl = $conversation->photoUrl(); @endphp
                                    @if ($groupPhotoUrl)
                                        <img src="{{ $groupPhotoUrl }}" alt="Foto grup {{ $conversation->name }}" class="h-10 w-10 shrink-0 rounded-2xl object-cover">
                                    @else
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-100 text-emerald-700 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="users.svg" /></span>
                                    @endif
                                    <h1 class="text-2xl font-bold text-slate-900 group-hover:text-emerald-600 dark:text-slate-900">{{ $conversation->name }}</h1>
                                    <span class="text-slate-400 group-hover:text-emerald-600 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="settings.svg" /></span>
                                </a>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
                                    {{ $conversation->participants->count() }} anggota · <a href="{{ route('chat.settings', $conversation) }}" class="font-semibold text-emerald-600 hover:underline">Pengaturan grup</a>
                                </p>
                            </div>
                            <div class="relative shrink-0">
                                <button type="button" @click="groupMenu = !groupMenu" @click.outside="groupMenu = false" aria-label="Menu grup" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-xl text-slate-500 transition hover:bg-slate-50 hover:text-slate-700">⋮</button>
                                <div x-show="groupMenu" x-transition x-cloak class="absolute right-0 top-12 z-20 w-48 rounded-xl border border-emerald-100 bg-white py-1 text-sm shadow-lg">
                                    @if ($canManageGroup)
                                        <button type="button" @click="groupMenu = false; addOpen = true" class="block w-full px-4 py-2 text-left font-semibold text-emerald-700 hover:bg-emerald-50">Tambah anggota</button>
                                    @endif
                                    <a href="{{ route('chat.settings', $conversation) }}" class="block px-4 py-2 font-semibold text-slate-700 hover:bg-emerald-50">Pengaturan grup</a>
                                </div>
                            </div>
                        </div>

                        @if ($canManageGroup)
                            {{-- Modal tambah anggota: petani sewilayah gapoktan yang belum di grup --}}
                            <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" @keydown.escape.window="addOpen = false">
                                <div @click.outside="addOpen = false" class="flex max-h-[80vh] w-full max-w-md flex-col rounded-2xl bg-white p-6 shadow-2xl">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-950">Tambah anggota</h3>
                                            <p class="mt-1 text-sm text-slate-500">Petani di wilayah gapoktan yang belum tergabung.</p>
                                        </div>
                                        <button type="button" @click="addOpen = false" class="text-slate-400 hover:text-slate-700 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="x.svg" /></button>
                                    </div>
                                    <div class="mt-4 min-h-0 flex-1 overflow-y-auto">
                                        @forelse ($addableUsers as $candidate)
                                            <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 last:border-0">
                                                <div class="flex min-w-0 items-center gap-3">
                                                    @if ($candidate->avatarUrl())
                                                        <img src="{{ $candidate->avatarUrl() }}" alt="{{ $candidate->name }}" class="h-10 w-10 shrink-0 rounded-xl object-cover">
                                                    @else
                                                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-600 text-sm font-bold text-white">{{ strtoupper(mb_substr($candidate->name, 0, 1)) }}</div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <p class="truncate font-bold text-slate-950">{{ $candidate->name }}</p>
                                                        <p class="truncate text-xs text-slate-500">{{ $candidate->email }}</p>
                                                    </div>
                                                </div>
                                                <form method="POST" action="{{ route('chat.members.add', [$conversation, $candidate]) }}" class="shrink-0">
                                                    @csrf
                                                    <button type="submit" class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-emerald-500">Tambahkan</button>
                                                </form>
                                            </div>
                                        @empty
                                            <p class="py-8 text-center text-sm text-slate-500">Tidak ada petani lain di wilayah gapoktan yang bisa ditambahkan.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-slate-900">{{ $otherParticipant->name }}</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">{{ $otherParticipant->email }}</p>
                    @endif
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <section id="chat-panel" class="relative mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                    <div id="chat-dropzone-overlay" class="pointer-events-none absolute inset-0 z-20 hidden items-center justify-center bg-emerald-600/10 backdrop-blur-sm">
                        <div class="rounded-2xl border-2 border-dashed border-emerald-500 bg-white px-6 py-4 text-sm font-bold text-emerald-700 shadow-lg">
                            Lepas foto di sini untuk mengirim
                        </div>
                    </div>

                    <div id="pinned-banner" data-unpin-url="{{ route('chat.unpin', $conversation) }}" class="{{ $pinnedMessage ? 'flex' : 'hidden' }} items-start gap-3 border-b border-amber-100 bg-amber-50 px-4 py-3">
                        <span class="mt-0.5 [&>svg]:h-4 [&>svg]:w-4"><x-app-icon name="bookmark.svg" /></span>
                        <button type="button" id="pinned-jump" class="min-w-0 flex-1 text-left">
                            <p class="text-xs font-bold uppercase tracking-wide text-amber-700">Pengumuman disematkan</p>
                            <p id="pinned-body" class="mt-0.5 truncate text-sm font-semibold text-slate-800">{{ $pinnedMessage['body'] ?? '' }}</p>
                        </button>
                        @if ($canPin)
                            <button type="button" id="pinned-unpin" class="shrink-0 rounded-lg px-2 py-1 text-xs font-bold text-amber-700 transition hover:bg-amber-100">Lepas</button>
                        @endif
                    </div>

                    <div
                        id="chat-messages"
                        data-poll-url="{{ route('chat.poll', $conversation) }}"
                        data-send-url="{{ route('chat.messages.store', $conversation) }}"
                        data-pin-url-base="{{ url('chat/' . $conversation->id . '/pin') }}"
                        data-can-pin="{{ $canPin ? '1' : '0' }}"
                        data-can-manage-group="{{ ($canManageGroup ?? false) ? '1' : '0' }}"
                        data-members-url-base="{{ url('chat/' . $conversation->id . '/members') }}"
                        data-pinned-id="{{ $pinnedMessage['id'] ?? '' }}"
                        data-last-id="{{ $messages->last()?->id ?? 0 }}"
                        data-synced-at="{{ now()->toIso8601String() }}"
                        data-is-group="{{ $conversation->isGroup() ? '1' : '0' }}"
                        data-conversation-id="{{ $conversation->id }}"
                        data-current-user-id="{{ auth()->id() }}"
                        class="flex h-[520px] flex-col gap-4 overflow-y-auto bg-gradient-to-b from-emerald-50/80 to-white p-5"
                    >
                        @php $groupAdminIds = $conversation->isGroup() ? $conversation->participants->filter(fn ($p) => $p->pivot->is_admin)->pluck('id')->all() : []; @endphp
                        @foreach ($messages as $message)
                            @if ($message->isSystem())
                                <div class="flex justify-center" data-message-id="{{ $message->id }}" data-message-type="system">
                                    <span class="rounded-full bg-emerald-100/70 px-4 py-1.5 text-center text-xs font-semibold text-emerald-800">{{ $message->body }}</span>
                                </div>
                                @continue
                            @endif
                            @php
                                $isMine = $message->sender_id === auth()->id();
                                $senderAvatarUrl = $message->sender->avatarUrl();
                            @endphp
                            <div
                                class="flex items-start {{ $isMine ? 'justify-end' : '' }} gap-3"
                                data-message-id="{{ $message->id }}"
                                data-body="{{ $message->body }}"
                                data-edited-at="{{ $message->edited_at?->toIso8601String() }}"
                                data-created-at="{{ $message->created_at->toIso8601String() }}"
                                data-attachment-url="{{ $message->attachmentUrl() }}"
                                data-sender-name="{{ $message->sender->name }}"
                                data-sender-avatar-url="{{ $senderAvatarUrl }}"
                            >
                                @unless ($isMine)
                                    @if ($senderAvatarUrl)
                                        <img src="{{ $senderAvatarUrl }}" alt="Foto profil {{ $message->sender->name }}" class="h-10 w-10 shrink-0 rounded-2xl object-cover">
                                    @else
                                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-sm font-bold text-white">
                                            {{ strtoupper(mb_substr($message->sender->name, 0, 1)) }}
                                        </div>
                                    @endif
                                @endunless

                                <div class="group relative max-w-[80%]">
                                    @if ($conversation->isGroup() && ! $isMine)
                                        @php $senderIsAdmin = in_array($message->sender_id, $groupAdminIds, true); @endphp
                                        <div class="mb-1 flex items-center gap-1">
                                            <p class="message-sender-name text-xs font-bold text-emerald-700">{{ $message->sender->name }}</p>
                                            <div class="relative">
                                                <button type="button" class="member-menu-btn grid h-5 w-5 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700">⋮</button>
                                                <div class="member-menu absolute left-0 top-6 z-10 hidden w-40 rounded-xl border border-emerald-100 bg-white py-1 text-xs shadow-lg" data-sender-id="{{ $message->sender_id }}" data-sender-name="{{ $message->sender->name }}">
                                                    <button type="button" data-member-action="report" class="block w-full px-3 py-2 text-left font-semibold text-amber-700 hover:bg-amber-50">Laporkan</button>
                                                    @if ($canManageGroup ?? false)
                                                        <button type="button" data-member-action="admin" class="block w-full px-3 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">{{ $senderIsAdmin ? 'Hapus admin' : 'Jadikan admin' }}</button>
                                                        @unless ($senderIsAdmin)
                                                            <button type="button" data-member-action="kick" class="block w-full px-3 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Keluarkan</button>
                                                        @endunless
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="message-bubble rounded-2xl {{ $isMine ? 'rounded-tr-sm bg-emerald-600 text-white' : 'rounded-tl-sm border border-emerald-100 bg-white text-slate-700' }} px-4 py-3 text-sm leading-6 shadow-sm">
                                        @if ($message->attachmentUrl())
                                            @if ($message->attachmentIsImage())
                                                <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="message-attachment-link mb-2 block">
                                                    <img src="{{ $message->attachmentUrl() }}" class="max-h-64 w-auto rounded-lg" alt="Lampiran foto">
                                                </a>
                                            @else
                                                <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="message-attachment-link mb-2 flex items-center gap-2 rounded-lg border {{ $isMine ? 'border-white/30 bg-white/10' : 'border-emerald-100 bg-emerald-50' }} px-3 py-2">
                                                    <span class="[&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="file-text.svg" /></span>
                                                    <span class="truncate text-sm font-semibold">{{ $message->attachmentName() }}</span>
                                                </a>
                                            @endif
                                        @endif
                                        <div class="message-text-area {{ $message->body ? '' : 'hidden' }}">
                                            <span class="message-body">{{ $message->body }}</span>
                                            <span class="message-edited ml-1 text-xs opacity-70 {{ ! $message->edited_at ? 'hidden' : '' }}">(diedit)</span>
                                        </div>
                                    </div>

                                    @if ($isMine)
                                        <button type="button" class="dot-menu-btn absolute -top-2 -left-7 hidden h-7 w-7 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700 group-hover:grid">
                                            ⋮
                                        </button>
                                        <div class="dot-menu absolute right-0 top-6 z-10 hidden w-36 rounded-xl border border-emerald-100 bg-white py-1 text-sm shadow-lg">
                                            <button type="button" data-action="edit" class="block w-full px-4 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">Edit</button>
                                            @if ($canPin)
                                                <button type="button" data-action="pin" class="block w-full px-4 py-2 text-left font-semibold text-amber-700 hover:bg-amber-50">Pin pengumuman</button>
                                            @endif
                                            <button type="button" data-action="delete" class="block w-full px-4 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                        </div>
                                    @endif

                                    @if ($isMine && ! $conversation->isGroup())
                                        <p class="message-status mt-1 text-right text-xs {{ $message->read_at ? 'text-emerald-600' : 'text-slate-400' }}">{{ $message->read_at ? '✓✓ Dibaca' : '✓ Terkirim' }}</p>
                                    @endif

                                    @if ($isMine && $conversation->isGroup())
                                        @php
                                            $createdIso = $message->created_at->toIso8601String();
                                            $readN = collect($groupReads)->filter(fn ($t) => $t >= $createdIso)->count();
                                            $allRead = $groupTotalOthers > 0 && $readN >= $groupTotalOthers;
                                        @endphp
                                        <p class="message-status mt-1 text-right text-xs {{ $readN > 0 ? 'text-emerald-600' : 'text-slate-400' }}">{{ $readN <= 0 ? '✓ Terkirim' : ($allRead ? '✓✓ Dibaca semua' : '✓✓ Dibaca ' . $readN) }}</p>
                                    @endif
                                </div>

                                @if ($isMine)
                                    @if ($senderAvatarUrl)
                                        <img src="{{ $senderAvatarUrl }}" alt="Foto profil {{ $message->sender->name }}" class="h-10 w-10 shrink-0 rounded-2xl object-cover">
                                    @else
                                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-slate-900 text-sm font-bold text-white">
                                            {{ strtoupper(mb_substr($message->sender->name, 0, 1)) }}
                                        </div>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div id="attachment-preview" class="hidden items-center gap-3 border-t border-emerald-100 bg-emerald-50/60 px-4 py-3">
                        <img id="attachment-preview-img" class="h-14 w-14 rounded-lg object-cover" alt="Preview">
                        <span class="flex-1 truncate text-xs font-semibold text-emerald-800">Foto siap dikirim</span>
                        <button type="button" id="attachment-remove-btn" class="rounded-lg px-2 py-1 text-xs font-bold text-red-600 hover:bg-red-50">Batal</button>
                    </div>

                    <p id="attachment-error" class="hidden border-t border-red-100 bg-red-50 px-4 py-2 text-xs font-bold text-red-600"></p>

                    <form id="chat-form" class="border-t border-emerald-100 bg-white p-4">
                        <input type="file" id="attachment-input" accept="image/png,image/jpeg,image/jpg,application/pdf,.doc,.docx" class="hidden">
                        <div class="flex items-center gap-3">
                            <button type="button" id="attachment-btn" class="grid h-11 w-11 shrink-0 appearance-none place-items-center rounded-xl border border-emerald-200 bg-white text-emerald-700 transition hover:bg-emerald-50 [color-scheme:light]" aria-label="Kirim foto" title="Kirim foto">
                                <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">{!! file_get_contents(resource_path('icons/camera.svg')) !!}</span>
                            </button>
                            <div class="relative flex-1">
                                <input
                                    id="chat-input"
                                    type="text"
                                    class="min-h-12 w-full appearance-none rounded-full border-emerald-100 bg-white py-3 pl-4 pr-14 text-sm text-slate-950 shadow-sm [color-scheme:light] focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    placeholder="Tulis pesan..."
                                    autocomplete="off"
                                >
                                <button type="submit" id="chat-send" aria-label="Kirim" title="Kirim" class="absolute right-1.5 top-1/2 grid h-9 w-9 -translate-y-1/2 appearance-none place-items-center rounded-full border border-emerald-200 bg-white text-emerald-600 shadow-sm transition [color-scheme:light] focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                                    <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">{!! file_get_contents(resource_path('icons/send.svg')) !!}</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </section>

                {{-- Modal laporan anggota (dipicu dari titik-tiga pesan) --}}
                <div id="member-report-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
                    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                        <h3 class="text-lg font-bold text-slate-950">Laporkan <span id="member-report-name"></span></h3>
                        <p class="mt-1 text-sm text-slate-500">Laporan diteruskan ke admin platform.</p>
                        <form id="member-report-form" method="POST" class="mt-4">
                            @csrf
                            <textarea id="member-report-reason" name="reason" rows="4" maxlength="1000" required placeholder="Jelaskan alasan laporan..." class="w-full rounded-xl border-emerald-100 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" id="member-report-cancel" class="rounded-xl px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-50">Batal</button>
                                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500">Kirim Laporan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        (() => {
            const container = document.getElementById('chat-messages');
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-input');
            const attachmentBtn = document.getElementById('attachment-btn');
            const attachmentInput = document.getElementById('attachment-input');
            const attachmentPreview = document.getElementById('attachment-preview');
            const attachmentPreviewImg = document.getElementById('attachment-preview-img');
            const attachmentRemoveBtn = document.getElementById('attachment-remove-btn');
            const attachmentError = document.getElementById('attachment-error');
            const chatPanel = document.getElementById('chat-panel');
            const dropzoneOverlay = document.getElementById('chat-dropzone-overlay');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const MAX_ATTACHMENT_BYTES = 5 * 1024 * 1024;
            const ALLOWED_ATTACHMENT_EXT = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];

            if (!container || !form || !input) {
                return;
            }

            const sendBtn = document.getElementById('chat-send');

            function updateSendButtonState() {
                if (!sendBtn) return;
                const active = input.value.trim().length > 0 || document.activeElement === input;
                sendBtn.classList.toggle('bg-emerald-600', active);
                sendBtn.classList.toggle('text-white', active);
                sendBtn.classList.toggle('border-emerald-200', !active);
                sendBtn.classList.toggle('bg-white', !active);
                sendBtn.classList.toggle('text-emerald-600', !active);
            }

            input.addEventListener('input', updateSendButtonState);
            input.addEventListener('focus', updateSendButtonState);
            input.addEventListener('blur', updateSendButtonState);

            const pollUrl = container.dataset.pollUrl;
            const sendUrl = container.dataset.sendUrl;
            const isGroup = container.dataset.isGroup === '1';
            let groupReads = @json($groupReads ?? []);
            let groupTotalOthers = {{ $groupTotalOthers ?? 0 }};
            const pinUrlBase = container.dataset.pinUrlBase;
            const canPin = container.dataset.canPin === '1';
            const pinnedBanner = document.getElementById('pinned-banner');
            const pinnedBodyEl = document.getElementById('pinned-body');
            const pinnedUnpinBtn = document.getElementById('pinned-unpin');
            const pinnedJumpBtn = document.getElementById('pinned-jump');
            let pinnedId = container.dataset.pinnedId ? parseInt(container.dataset.pinnedId, 10) : null;
            const canManageGroup = container.dataset.canManageGroup === '1';
            const membersUrlBase = container.dataset.membersUrlBase;
            const reportModal = document.getElementById('member-report-modal');
            const reportForm = document.getElementById('member-report-form');
            const reportNameEl = document.getElementById('member-report-name');
            const reportCancelBtn = document.getElementById('member-report-cancel');
            let lastId = parseInt(container.dataset.lastId || '0', 10);
            let syncedAt = container.dataset.syncedAt;
            let selectedFile = null;

            container.scrollTop = container.scrollHeight;

            function showAttachmentError(message) {
                attachmentError.textContent = message;
                attachmentError.classList.remove('hidden');
            }

            function clearAttachmentError() {
                attachmentError.classList.add('hidden');
                attachmentError.textContent = '';
            }

            function clearAttachment() {
                selectedFile = null;
                attachmentInput.value = '';
                attachmentPreview.classList.add('hidden');
                attachmentPreviewImg.src = '';
            }

            function handleSelectedFile(file) {
                clearAttachmentError();

                if (!file) {
                    return;
                }

                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!ALLOWED_ATTACHMENT_EXT.includes(ext)) {
                    showAttachmentError('File harus berupa foto (png/jpg) atau dokumen (pdf/doc/docx).');
                    return;
                }

                if (file.size > MAX_ATTACHMENT_BYTES) {
                    showAttachmentError('Ukuran file maksimal 5MB.');
                    return;
                }

                selectedFile = file;
                const previewLabel = attachmentPreview.querySelector('span');

                if (file.type.startsWith('image/')) {
                    attachmentPreviewImg.src = URL.createObjectURL(file);
                    attachmentPreviewImg.classList.remove('hidden');
                    if (previewLabel) previewLabel.textContent = 'Foto siap dikirim';
                } else {
                    attachmentPreviewImg.src = '';
                    attachmentPreviewImg.classList.add('hidden');
                    if (previewLabel) previewLabel.textContent = file.name;
                }

                attachmentPreview.classList.remove('hidden');
                attachmentPreview.classList.add('flex');
            }

            attachmentBtn.addEventListener('click', () => attachmentInput.click());

            attachmentInput.addEventListener('change', () => {
                handleSelectedFile(attachmentInput.files[0]);
                attachmentInput.value = '';
            });

            attachmentRemoveBtn.addEventListener('click', clearAttachment);

            let dragCounter = 0;

            function showDropzone() {
                dropzoneOverlay.classList.remove('hidden');
                dropzoneOverlay.classList.add('flex');
            }

            function hideDropzone() {
                dropzoneOverlay.classList.add('hidden');
                dropzoneOverlay.classList.remove('flex');
            }

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach((eventName) => {
                chatPanel.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                });
            });

            chatPanel.addEventListener('dragenter', () => {
                dragCounter += 1;
                showDropzone();
            });

            chatPanel.addEventListener('dragleave', () => {
                dragCounter = Math.max(0, dragCounter - 1);

                if (dragCounter === 0) {
                    hideDropzone();
                }
            });

            chatPanel.addEventListener('drop', (event) => {
                dragCounter = 0;
                hideDropzone();

                const file = event.dataTransfer?.files?.[0];
                handleSelectedFile(file);
            });

            function closeAllMenus() {
                container.querySelectorAll('.dot-menu').forEach((menu) => menu.classList.add('hidden'));
            }

            function setBubbleContent(bubble, message) {
                bubble.innerHTML = '';

                if (message.attachment_url) {
                    const link = document.createElement('a');
                    link.href = message.attachment_url;
                    link.target = '_blank';
                    link.rel = 'noopener';

                    if (message.attachment_is_image !== false) {
                        link.className = 'message-attachment-link mb-2 block';
                        const img = document.createElement('img');
                        img.src = message.attachment_url;
                        img.className = 'max-h-64 w-auto rounded-lg';
                        img.alt = 'Lampiran foto';
                        link.appendChild(img);
                    } else {
                        link.className = `message-attachment-link mb-2 flex items-center gap-2 rounded-lg border px-3 py-2 ${message.is_mine ? 'border-white/30 bg-white/10' : 'border-emerald-100 bg-emerald-50'}`;
                        const icon = document.createElement('span');
                        icon.className = 'inline-flex [&>svg]:h-5 [&>svg]:w-5';
                        icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text-icon lucide-file-text"><path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"/><path d="M14 2v5a1 1 0 0 0 1 1h5"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>';
                        const name = document.createElement('span');
                        name.className = 'truncate text-sm font-semibold';
                        name.textContent = message.attachment_name || 'Dokumen';
                        link.appendChild(icon);
                        link.appendChild(name);
                    }

                    bubble.appendChild(link);
                }

                const textArea = document.createElement('div');
                textArea.className = `message-text-area ${message.body ? '' : 'hidden'}`;

                const bodySpan = document.createElement('span');
                bodySpan.className = 'message-body';
                bodySpan.textContent = message.body || '';

                const editedSpan = document.createElement('span');
                editedSpan.className = `message-edited ml-1 text-xs opacity-70 ${message.edited_at ? '' : 'hidden'}`;
                editedSpan.textContent = '(diedit)';

                textArea.appendChild(bodySpan);
                textArea.appendChild(editedSpan);
                bubble.appendChild(textArea);
            }

            function buildRow(message) {
                const row = document.createElement('div');
                row.className = `flex items-start ${message.is_mine ? 'justify-end' : ''} gap-3`;
                row.dataset.messageId = message.id;

                if (!message.is_mine) {
                    row.appendChild(buildAvatar(message, false));
                }

                const wrapper = document.createElement('div');
                wrapper.className = 'group relative max-w-[80%]';

                if (isGroup && !message.is_mine) {
                    wrapper.appendChild(buildMemberMenu(message));
                }

                const bubble = document.createElement('div');
                bubble.className = 'message-bubble rounded-2xl px-4 py-3 text-sm leading-6 shadow-sm';
                wrapper.appendChild(bubble);

                if (message.is_mine) {
                    const dotButton = document.createElement('button');
                    dotButton.type = 'button';
                    dotButton.className = 'dot-menu-btn absolute -top-2 -left-7 hidden h-7 w-7 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700 group-hover:grid';
                    dotButton.textContent = '⋮';
                    wrapper.appendChild(dotButton);

                    const menu = document.createElement('div');
                    menu.className = 'dot-menu absolute right-0 top-6 z-10 hidden w-36 rounded-xl border border-emerald-100 bg-white py-1 text-sm shadow-lg';
                    menu.innerHTML = `
                        <button type="button" data-action="edit" class="block w-full px-4 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">Edit</button>
                        ${canPin ? '<button type="button" data-action="pin" class="block w-full px-4 py-2 text-left font-semibold text-amber-700 hover:bg-amber-50">Pin pengumuman</button>' : ''}
                        <button type="button" data-action="delete" class="block w-full px-4 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                    `;
                    wrapper.appendChild(menu);

                    const status = document.createElement('p');
                    status.className = 'message-status mt-1 text-right text-xs';
                    wrapper.appendChild(status);
                }

                row.appendChild(wrapper);

                if (message.is_mine) {
                    row.appendChild(buildAvatar(message, true));
                }

                return row;
            }

            function buildAvatar(message, isMine) {
                if (message.sender_avatar_url) {
                    const avatar = document.createElement('img');
                    avatar.src = message.sender_avatar_url;
                    avatar.alt = `Foto profil ${message.sender_name}`;
                    avatar.className = 'h-10 w-10 shrink-0 rounded-2xl object-cover';

                    return avatar;
                }

                const avatar = document.createElement('div');
                avatar.className = isMine
                    ? 'grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-slate-900 text-sm font-bold text-white'
                    : 'grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-sm font-bold text-white';
                avatar.textContent = (message.sender_name || '?').charAt(0).toUpperCase();

                return avatar;
            }

            function applyMessageState(row, message) {
                row.dataset.body = message.body || '';
                row.dataset.editedAt = message.edited_at || '';
                row.dataset.createdAt = message.created_at || row.dataset.createdAt || '';
                row.dataset.attachmentUrl = message.attachment_url || '';
                row.dataset.senderName = message.sender_name || row.dataset.senderName || '';
                row.dataset.senderAvatarUrl = message.sender_avatar_url || row.dataset.senderAvatarUrl || '';

                const bubble = row.querySelector('.message-bubble');
                bubble.classList.remove('rounded-tr-sm', 'bg-emerald-600', 'text-white', 'rounded-tl-sm', 'border', 'border-emerald-100', 'bg-white', 'text-slate-700');

                if (message.is_mine) {
                    bubble.classList.add('rounded-tr-sm', 'bg-emerald-600', 'text-white');
                } else {
                    bubble.classList.add('rounded-tl-sm', 'border', 'border-emerald-100', 'bg-white', 'text-slate-700');
                }

                setBubbleContent(bubble, message);

                const status = row.querySelector('.message-status');
                if (status) {
                    if (isGroup) {
                        applyGroupStatus(status, row.dataset.createdAt);
                    } else if (message.read_at !== undefined) {
                        const read = !!message.read_at;
                        status.textContent = read ? '✓✓ Dibaca' : '✓ Terkirim';
                        status.classList.toggle('text-emerald-600', read);
                        status.classList.toggle('text-slate-400', !read);
                    }
                }
            }

            function groupReadCount(createdAtIso) {
                if (!createdAtIso) return 0;
                const t = Date.parse(createdAtIso);
                return groupReads.reduce((n, r) => n + (Date.parse(r) >= t ? 1 : 0), 0);
            }

            function applyGroupStatus(statusEl, createdAtIso) {
                const n = groupReadCount(createdAtIso);
                const allRead = groupTotalOthers > 0 && n >= groupTotalOthers;
                statusEl.textContent = n <= 0 ? '✓ Terkirim' : (allRead ? '✓✓ Dibaca semua' : `✓✓ Dibaca ${n}`);
                statusEl.classList.toggle('text-emerald-600', n > 0);
                statusEl.classList.toggle('text-slate-400', n <= 0);
            }

            function refreshGroupStatuses() {
                container.querySelectorAll('.message-status').forEach((statusEl) => {
                    const row = statusEl.closest('[data-message-id]');
                    if (row) applyGroupStatus(statusEl, row.dataset.createdAt);
                });
            }

            function updatePinnedBanner(pinned) {
                if (!pinnedBanner) return;

                if (pinned && pinned.id) {
                    pinnedId = pinned.id;
                    if (pinnedBodyEl) pinnedBodyEl.textContent = pinned.body || '';
                    pinnedBanner.classList.remove('hidden');
                    pinnedBanner.classList.add('flex');
                } else {
                    pinnedId = null;
                    pinnedBanner.classList.add('hidden');
                    pinnedBanner.classList.remove('flex');
                }
            }

            async function pinMessage(row) {
                if (!row || !pinUrlBase) return;

                try {
                    const response = await fetch(`${pinUrlBase}/${row.dataset.messageId}`, {
                        method: 'PATCH',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken ?? '' },
                    });
                    if (!response.ok) return;
                    const data = await response.json();
                    updatePinnedBanner(data.pinned);
                } catch (error) {
                    // Biarkan pengguna mencoba lagi.
                }
            }

            pinnedUnpinBtn?.addEventListener('click', async () => {
                try {
                    const response = await fetch(pinnedBanner.dataset.unpinUrl, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken ?? '' },
                    });
                    if (!response.ok) return;
                    updatePinnedBanner(null);
                } catch (error) {
                    // Biarkan pengguna mencoba lagi.
                }
            });

            pinnedJumpBtn?.addEventListener('click', () => {
                if (!pinnedId) return;
                const target = container.querySelector(`[data-message-id="${pinnedId}"]`);
                if (!target) return;
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                target.classList.add('rounded-2xl', 'ring-2', 'ring-amber-400');
                setTimeout(() => target.classList.remove('rounded-2xl', 'ring-2', 'ring-amber-400'), 1500);
            });

            function buildMemberMenu(message) {
                const wrap = document.createElement('div');
                wrap.className = 'mb-1 flex items-center gap-1';

                const name = document.createElement('p');
                name.className = 'message-sender-name text-xs font-bold text-emerald-700';
                name.textContent = message.sender_name || '';
                wrap.appendChild(name);

                const rel = document.createElement('div');
                rel.className = 'relative';

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'member-menu-btn grid h-5 w-5 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700';
                btn.textContent = '⋮';
                rel.appendChild(btn);

                const menu = document.createElement('div');
                menu.className = 'member-menu absolute left-0 top-6 z-10 hidden w-40 rounded-xl border border-emerald-100 bg-white py-1 text-xs shadow-lg';
                menu.dataset.senderId = message.sender_id || '';
                menu.dataset.senderName = message.sender_name || '';
                const isAdmin = message.sender_is_admin === true;
                let html = '<button type="button" data-member-action="report" class="block w-full px-3 py-2 text-left font-semibold text-amber-700 hover:bg-amber-50">Laporkan</button>';
                if (canManageGroup) {
                    html += `<button type="button" data-member-action="admin" class="block w-full px-3 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">${isAdmin ? 'Hapus admin' : 'Jadikan admin'}</button>`;
                    if (!isAdmin) {
                        html += '<button type="button" data-member-action="kick" class="block w-full px-3 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Keluarkan</button>';
                    }
                }
                menu.innerHTML = html;
                rel.appendChild(menu);
                wrap.appendChild(rel);
                return wrap;
            }

            function closeAllMemberMenus() {
                container.querySelectorAll('.member-menu').forEach((m) => m.classList.add('hidden'));
            }

            function submitMemberForm(url, method) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;
                form.innerHTML = `<input type="hidden" name="_token" value="${csrfToken ?? ''}"><input type="hidden" name="_method" value="${method}">`;
                document.body.appendChild(form);
                form.submit();
            }

            function openReportModal(uid, name) {
                if (!reportModal || !reportForm) return;
                reportForm.action = `${membersUrlBase}/${uid}/report`;
                if (reportNameEl) reportNameEl.textContent = name || '';
                const reasonEl = document.getElementById('member-report-reason');
                if (reasonEl) reasonEl.value = '';
                reportModal.classList.remove('hidden');
                reportModal.classList.add('flex');
            }

            function closeReportModal() {
                if (!reportModal) return;
                reportModal.classList.add('hidden');
                reportModal.classList.remove('flex');
            }

            reportCancelBtn?.addEventListener('click', closeReportModal);
            reportModal?.addEventListener('click', (event) => {
                if (event.target === reportModal) closeReportModal();
            });

            function buildSystemRow(message) {
                const row = document.createElement('div');
                row.className = 'flex justify-center';
                row.dataset.messageId = message.id;
                row.dataset.messageType = 'system';

                const pill = document.createElement('span');
                pill.className = 'rounded-full bg-emerald-100/70 px-4 py-1.5 text-center text-xs font-semibold text-emerald-800';
                pill.textContent = message.body || '';
                row.appendChild(pill);

                return row;
            }

            function renderMessage(message) {
                const existingRow = container.querySelector(`[data-message-id="${message.id}"]`);

                if (existingRow) {
                    // Pesan sistem tidak pernah berubah; cukup pertahankan yang ada.
                    if (message.type !== 'system') {
                        applyMessageState(existingRow, message);
                    }
                    return;
                }

                const row = message.type === 'system' ? buildSystemRow(message) : buildRow(message);

                if (message.type !== 'system') {
                    applyMessageState(row, message);
                }

                container.appendChild(row);
                lastId = Math.max(lastId, message.id);
            }

            async function poll() {
                try {
                    const response = await fetch(`${pollUrl}?after_id=${lastId}&since=${encodeURIComponent(syncedAt)}`, {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (!response.ok) {
                        return;
                    }

                    const data = await response.json();
                    const shouldScroll = container.scrollTop + container.clientHeight >= container.scrollHeight - 40;

                    data.messages.forEach(renderMessage);
                    syncedAt = data.synced_at;

                    if (isGroup && Array.isArray(data.group_reads)) {
                        groupReads = data.group_reads;
                        groupTotalOthers = data.group_total_others ?? groupTotalOthers;
                        refreshGroupStatuses();
                    }

                    if ('pinned' in data) {
                        updatePinnedBanner(data.pinned);
                    }

                    if (data.messages.length && shouldScroll) {
                        container.scrollTop = container.scrollHeight;
                    }
                } catch (error) {
                    // Diam-diam abaikan kegagalan polling agar tidak mengganggu pengguna.
                }
            }

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const body = input.value.trim();

                if (!body && !selectedFile) {
                    return;
                }

                const formData = new FormData();
                formData.append('body', body);

                if (selectedFile) {
                    formData.append('attachment', selectedFile);
                }

                input.value = '';
                updateSendButtonState();
                const fileToRestore = selectedFile;
                clearAttachment();

                try {
                    const response = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken ?? '',
                        },
                        body: formData,
                    });

                    if (!response.ok) {
                        input.value = body;
                        selectedFile = fileToRestore;
                        return;
                    }

                    const data = await response.json();
                    renderMessage(data.message);
                    container.scrollTop = container.scrollHeight;
                } catch (error) {
                    input.value = body;
                    selectedFile = fileToRestore;
                }
            });

            container.addEventListener('click', (event) => {
                const dotButton = event.target.closest('.dot-menu-btn');

                if (dotButton) {
                    const menu = dotButton.parentElement.querySelector('.dot-menu');
                    const wasHidden = menu.classList.contains('hidden');
                    closeAllMenus();
                    closeAllMemberMenus();
                    menu.classList.toggle('hidden', !wasHidden);
                    return;
                }

                const memberMenuBtn = event.target.closest('.member-menu-btn');
                if (memberMenuBtn) {
                    const menu = memberMenuBtn.parentElement.querySelector('.member-menu');
                    const wasHidden = menu.classList.contains('hidden');
                    closeAllMenus();
                    closeAllMemberMenus();
                    menu.classList.toggle('hidden', !wasHidden);
                    return;
                }

                const memberAction = event.target.closest('[data-member-action]');
                if (memberAction) {
                    const menu = memberAction.closest('.member-menu');
                    const uid = menu?.dataset.senderId;
                    const sname = menu?.dataset.senderName;
                    closeAllMemberMenus();
                    if (!uid) return;

                    const action = memberAction.dataset.memberAction;
                    if (action === 'report') {
                        openReportModal(uid, sname);
                    } else if (action === 'kick') {
                        submitMemberForm(`${membersUrlBase}/${uid}`, 'DELETE');
                    } else if (action === 'admin') {
                        submitMemberForm(`${membersUrlBase}/${uid}/admin`, 'PATCH');
                    }
                    return;
                }

                const editButton = event.target.closest('[data-action="edit"]');
                const deleteButton = event.target.closest('[data-action="delete"]');
                const pinButton = event.target.closest('[data-action="pin"]');

                if (pinButton) {
                    closeAllMenus();
                    pinMessage(pinButton.closest('[data-message-id]'));
                    return;
                }

                if (editButton) {
                    closeAllMenus();
                    startEdit(editButton.closest('[data-message-id]'));
                    return;
                }

                if (deleteButton) {
                    closeAllMenus();
                    deleteMessage(deleteButton.closest('[data-message-id]'));
                    return;
                }

                if (!event.target.closest('.dot-menu') && !event.target.closest('.member-menu')) {
                    closeAllMenus();
                    closeAllMemberMenus();
                }
            });

            function startEdit(row) {
                const bubble = row.querySelector('.message-bubble');
                const textArea = bubble.querySelector('.message-text-area');
                const currentText = row.dataset.body;

                textArea.classList.remove('hidden');
                textArea.innerHTML = '';

                const editInput = document.createElement('input');
                editInput.type = 'text';
                editInput.value = currentText;
                editInput.className = 'w-full rounded-lg border-emerald-200 px-2 py-1 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500';

                const actions = document.createElement('div');
                actions.className = 'mt-2 flex justify-end gap-2';

                const saveBtn = document.createElement('button');
                saveBtn.type = 'button';
                saveBtn.textContent = 'Simpan';
                saveBtn.className = 'rounded-lg bg-white/20 px-2 py-1 text-xs font-bold hover:bg-white/30';

                const cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.textContent = 'Batal';
                cancelBtn.className = 'rounded-lg px-2 py-1 text-xs font-bold opacity-80 hover:opacity-100';

                actions.appendChild(cancelBtn);
                actions.appendChild(saveBtn);
                textArea.appendChild(editInput);
                textArea.appendChild(actions);
                editInput.focus();

                cancelBtn.addEventListener('click', () => {
                    applyMessageState(row, {
                        is_mine: true,
                        edited_at: row.dataset.editedAt || null,
                        body: currentText,
                        attachment_url: row.dataset.attachmentUrl || null,
                        sender_name: row.dataset.senderName,
                    });
                });

                saveBtn.addEventListener('click', async () => {
                    const newBody = editInput.value.trim();

                    if (!newBody && !row.dataset.attachmentUrl) {
                        return;
                    }

                    try {
                        const response = await fetch(`${sendUrl}/${row.dataset.messageId}`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken ?? '',
                            },
                            body: JSON.stringify({ body: newBody }),
                        });

                        if (!response.ok) {
                            return;
                        }

                        const data = await response.json();
                        renderMessage(data.message);
                    } catch (error) {
                        // Biarkan pengguna mencoba lagi.
                    }
                });
            }

            async function deleteMessage(row) {
                const confirmed = await window.confirmDialog({
                    title: 'Hapus pesan?',
                    message: 'Pesan ini akan dihapus permanen dari riwayat chat.',
                    okText: 'Ya, hapus',
                });
                if (!confirmed) {
                    return;
                }

                try {
                    const response = await fetch(`${sendUrl}/${row.dataset.messageId}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken ?? '',
                        },
                    });

                    if (!response.ok) {
                        return;
                    }

                    row.remove();
                } catch (error) {
                    // Biarkan pengguna mencoba lagi.
                }
            }

            // ---- Realtime via WebSocket (Laravel Reverb + Echo) ----
            // Polling tetap dijalankan sebagai fallback (dan untuk menandai
            // pesan terbaca), tetapi dengan interval lebih lambat karena
            // pengiriman utama kini lewat WebSocket.
            const conversationId = container.dataset.conversationId;
            const currentUserId = parseInt(container.dataset.currentUserId || '0', 10);

            function renderIncoming(message) {
                const isNew = !container.querySelector(`[data-message-id="${message.id}"]`);
                const shouldScroll = container.scrollTop + container.clientHeight >= container.scrollHeight - 40;

                renderMessage({ ...message, is_mine: message.sender_id === currentUserId });

                if (isNew && shouldScroll) {
                    container.scrollTop = container.scrollHeight;
                }
            }

            // app.js (berisi Echo) dimuat sebagai module yang ditunda, jadi
            // window.Echo baru tersedia setelah event "load".
            window.addEventListener('load', () => {
                if (window.Echo && conversationId) {
                    window.Echo.private(`conversation.${conversationId}`)
                        .listen('.message.sent', renderIncoming)
                        .listen('.message.deleted', (payload) => {
                            const row = container.querySelector(`[data-message-id="${payload.deleted_id}"]`);
                            row?.remove();
                        });

                    setInterval(poll, 15000);
                } else {
                    setInterval(poll, 3000);
                }
            });
        })();
    </script>
</x-app-layout>
