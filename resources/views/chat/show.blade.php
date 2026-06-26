<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-slate-100">
                    <a href="{{ route('chat.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-slate-500">← Kembali ke Chat</a>
                    @if ($conversation->isGroup())
                        <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-slate-900">👥 {{ $conversation->name }}</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
                            {{ $conversation->participants->count() }} anggota:
                            {{ $conversation->participants->pluck('name')->join(', ') }}
                        </p>
                    @else
                        <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-slate-900">{{ $otherParticipant->name }}</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">{{ $otherParticipant->email }}</p>
                    @endif
                </section>

                <section id="chat-panel" class="relative mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                    <div id="chat-dropzone-overlay" class="pointer-events-none absolute inset-0 z-20 hidden items-center justify-center bg-emerald-600/10 backdrop-blur-sm">
                        <div class="rounded-2xl border-2 border-dashed border-emerald-500 bg-white px-6 py-4 text-sm font-bold text-emerald-700 shadow-lg">
                            Lepas foto di sini untuk mengirim
                        </div>
                    </div>

                    <div
                        id="chat-messages"
                        data-poll-url="{{ route('chat.poll', $conversation) }}"
                        data-send-url="{{ route('chat.messages.store', $conversation) }}"
                        data-last-id="{{ $messages->last()?->id ?? 0 }}"
                        data-synced-at="{{ now()->toIso8601String() }}"
                        data-is-group="{{ $conversation->isGroup() ? '1' : '0' }}"
                        class="flex h-[520px] flex-col gap-4 overflow-y-auto bg-gradient-to-b from-emerald-50/80 to-white p-5"
                    >
                        @foreach ($messages as $message)
                            @php
                                $isMine = $message->sender_id === auth()->id();
                                $senderAvatarUrl = $message->sender->avatarUrl();
                            @endphp
                            <div
                                class="flex items-start {{ $isMine ? 'justify-end' : '' }} gap-3"
                                data-message-id="{{ $message->id }}"
                                data-body="{{ $message->body }}"
                                data-edited-at="{{ $message->edited_at?->toIso8601String() }}"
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
                                        <p class="message-sender-name mb-1 text-xs font-bold text-emerald-700">{{ $message->sender->name }}</p>
                                    @endif
                                    <div class="message-bubble rounded-2xl {{ $isMine ? 'rounded-tr-sm bg-emerald-600 text-white' : 'rounded-tl-sm border border-emerald-100 bg-white text-slate-700' }} px-4 py-3 text-sm leading-6 shadow-sm">
                                        @if ($message->attachmentUrl())
                                            <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="message-attachment-link mb-2 block">
                                                <img src="{{ $message->attachmentUrl() }}" class="max-h-64 w-auto rounded-lg" alt="Lampiran foto">
                                            </a>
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
                                        <div class="dot-menu absolute right-0 top-6 z-10 hidden w-32 rounded-xl border border-emerald-100 bg-white py-1 text-sm shadow-lg">
                                            <button type="button" data-action="edit" class="block w-full px-4 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">Edit</button>
                                            <button type="button" data-action="delete" class="block w-full px-4 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                        </div>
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
                        <input type="file" id="attachment-input" accept="image/*" class="hidden">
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
            const MAX_ATTACHMENT_BYTES = 2 * 1024 * 1024;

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

                if (!file.type.startsWith('image/')) {
                    showAttachmentError('File harus berupa foto.');
                    return;
                }

                if (file.size > MAX_ATTACHMENT_BYTES) {
                    showAttachmentError('Ukuran foto maksimal 2MB.');
                    return;
                }

                selectedFile = file;
                attachmentPreviewImg.src = URL.createObjectURL(file);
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
                    link.className = 'message-attachment-link mb-2 block';

                    const img = document.createElement('img');
                    img.src = message.attachment_url;
                    img.className = 'max-h-64 w-auto rounded-lg';
                    img.alt = 'Lampiran foto';

                    link.appendChild(img);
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
                    const senderLabel = document.createElement('p');
                    senderLabel.className = 'message-sender-name mb-1 text-xs font-bold text-emerald-700';
                    senderLabel.textContent = message.sender_name || '';
                    wrapper.appendChild(senderLabel);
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
                    menu.className = 'dot-menu absolute right-0 top-6 z-10 hidden w-32 rounded-xl border border-emerald-100 bg-white py-1 text-sm shadow-lg';
                    menu.innerHTML = `
                        <button type="button" data-action="edit" class="block w-full px-4 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">Edit</button>
                        <button type="button" data-action="delete" class="block w-full px-4 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                    `;
                    wrapper.appendChild(menu);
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
            }

            function renderMessage(message) {
                const existingRow = container.querySelector(`[data-message-id="${message.id}"]`);

                if (existingRow) {
                    applyMessageState(existingRow, message);
                    return;
                }

                const row = buildRow(message);
                applyMessageState(row, message);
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
                    menu.classList.toggle('hidden', !wasHidden);
                    return;
                }

                const editButton = event.target.closest('[data-action="edit"]');
                const deleteButton = event.target.closest('[data-action="delete"]');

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

                if (!event.target.closest('.dot-menu')) {
                    closeAllMenus();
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

            setInterval(poll, 3000);
        })();
    </script>
</x-app-layout>
