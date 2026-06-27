<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @if (auth()->user()->isPetani())
                @include('petani.gapoktan._sidebar')
            @else
                @include('customer._sidebar')
            @endif

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-slate-100">
                    <p class="text-sm font-bold uppercase text-slate-900 dark:text-slate-100">Bantuan</p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-900">Customer Service</h1>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-500">
                        Sampaikan laporan, kendala, atau pertanyaan Anda. Tim admin AgriConnect akan membalas di sini.
                    </p>
                </section>

                <section class="mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                    <div id="cs-messages" data-ticket-id="{{ $ticket->id }}" data-current-user-id="{{ auth()->id() }}" class="flex h-[520px] flex-col gap-4 overflow-y-auto bg-gradient-to-b from-emerald-50/80 to-white p-5">
                        <div class="flex items-start gap-3" data-cs-intro>
                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-xs font-bold text-white">CS</div>
                            <div class="max-w-[80%] rounded-2xl rounded-tl-sm border border-emerald-100 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm shadow-emerald-900/5">
                                Halo {{ auth()->user()->name }}, ada yang bisa kami bantu? Tulis pesan Anda di bawah ini.
                            </div>
                        </div>

                        @foreach ($messages as $message)
                            @include('support._message', [
                                'mine' => $message->sender_id === auth()->id(),
                                'body' => $message->body,
                                'name' => $message->sender->name,
                                'avatarUrl' => $message->is_admin ? null : $message->sender->avatarUrl(),
                                'time' => $message->created_at->format('d M, H:i'),
                            ])
                        @endforeach
                    </div>

                    <form id="cs-form" class="border-t border-emerald-100 bg-white p-4" data-last-id="{{ $messages->last()->id ?? 0 }}">
                        @csrf
                        <div class="relative">
                            <input
                                id="cs-input"
                                type="text"
                                class="min-h-12 w-full appearance-none rounded-full border-emerald-100 bg-white py-3 pl-4 pr-14 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition [color-scheme:light] placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                placeholder="Tulis pesan..."
                                autocomplete="off"
                            >
                            <button type="submit" id="cs-send" aria-label="Kirim" title="Kirim" class="absolute right-1.5 top-1/2 grid h-9 w-9 -translate-y-1/2 appearance-none place-items-center rounded-full border border-emerald-200 bg-white text-emerald-600 shadow-sm transition [color-scheme:light] focus:outline-none focus:ring-2 focus:ring-emerald-500/40 disabled:opacity-60">
                                <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">{!! file_get_contents(resource_path('icons/send.svg')) !!}</span>
                            </button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>

    <script>
        (() => {
            const form = document.getElementById('cs-form');
            const input = document.getElementById('cs-input');
            const messages = document.getElementById('cs-messages');
            const submitButton = form ? form.querySelector('button[type="submit"]') : null;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!form || !input || !messages) {
                return;
            }

            function updateSendButtonState() {
                if (!submitButton) return;
                const active = input.value.trim().length > 0 || document.activeElement === input;
                submitButton.classList.toggle('bg-emerald-600', active);
                submitButton.classList.toggle('text-white', active);
                submitButton.classList.toggle('border-emerald-200', !active);
                submitButton.classList.toggle('bg-white', !active);
                submitButton.classList.toggle('text-emerald-600', !active);
            }

            input.addEventListener('input', updateSendButtonState);
            input.addEventListener('focus', updateSendButtonState);
            input.addEventListener('blur', updateSendButtonState);

            let lastId = parseInt(form.dataset.lastId || '0', 10);

            function appendMessage(msg) {
                // Dedup: pesan yang sama bisa tiba via WebSocket sekaligus via
                // respons kirim/polling.
                if (msg.id && messages.querySelector(`[data-cs-message-id="${msg.id}"]`)) {
                    return;
                }

                const row = document.createElement('div');
                if (msg.id) {
                    row.dataset.csMessageId = msg.id;
                }
                row.className = msg.is_mine ? 'flex items-start justify-end gap-3' : 'flex items-start gap-3';

                const bubble = document.createElement('div');
                bubble.className = msg.is_mine
                    ? 'max-w-[80%] rounded-2xl rounded-tr-sm bg-emerald-600 px-4 py-3 text-sm leading-6 text-white shadow-sm shadow-emerald-900/20'
                    : 'max-w-[80%] rounded-2xl rounded-tl-sm border border-emerald-100 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm shadow-emerald-900/5';

                const text = document.createElement('p');
                text.className = 'm-0 whitespace-pre-line';
                text.textContent = msg.body;

                const meta = document.createElement('p');
                meta.className = msg.is_mine ? 'mt-1 text-right text-xs text-emerald-100' : 'mt-1 text-xs text-slate-400';
                meta.textContent = msg.created_at;

                bubble.appendChild(text);
                bubble.appendChild(meta);

                const avatar = buildAvatar(msg);

                if (msg.is_mine) {
                    row.appendChild(bubble);
                    row.appendChild(avatar);
                } else {
                    row.appendChild(avatar);
                    row.appendChild(bubble);
                }

                messages.appendChild(row);
                messages.scrollTop = messages.scrollHeight;

                if (msg.id && msg.id > lastId) {
                    lastId = msg.id;
                }
            }

            function buildAvatar(msg) {
                if (!msg.is_mine) {
                    const avatar = document.createElement('div');
                    avatar.className = 'grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-xs font-bold text-white';
                    avatar.textContent = 'CS';

                    return avatar;
                }

                if (msg.sender_avatar_url) {
                    const avatar = document.createElement('img');
                    avatar.src = msg.sender_avatar_url;
                    avatar.alt = `Foto profil ${msg.sender_name}`;
                    avatar.className = 'h-10 w-10 shrink-0 rounded-2xl object-cover';

                    return avatar;
                }

                const avatar = document.createElement('div');
                avatar.className = 'grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-slate-900 text-xs font-bold text-white';
                avatar.textContent = (msg.sender_name || '?').charAt(0).toUpperCase();

                return avatar;
            }

            async function send(value) {
                const body = value.trim();
                if (!body) return;

                input.value = '';
                updateSendButtonState();
                input.disabled = true;
                if (submitButton) submitButton.disabled = true;

                try {
                    const response = await fetch('{{ route('support.messages.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken ?? '',
                        },
                        body: JSON.stringify({ body }),
                    });

                    const data = await response.json();
                    if (response.ok && data.message) {
                        appendMessage(data.message);
                    }
                } catch (error) {
                    // Diamkan; pesan tetap di kolom input gagal terkirim.
                } finally {
                    input.disabled = false;
                    if (submitButton) submitButton.disabled = false;
                    input.focus();
                }
            }

            async function poll() {
                try {
                    const response = await fetch(`{{ route('support.poll') }}?after_id=${lastId}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const data = await response.json();
                    (data.messages || []).forEach(appendMessage);
                } catch (error) {
                    // abaikan error polling sementara
                }
            }

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                send(input.value);
            });

            // ---- Realtime via WebSocket (Laravel Reverb + Echo) ----
            // Polling tetap sebagai fallback (dan untuk menandai pesan terbaca),
            // tetapi diperlambat saat WebSocket aktif.
            const ticketId = messages.dataset.ticketId;
            const currentUserId = parseInt(messages.dataset.currentUserId || '0', 10);

            messages.scrollTop = messages.scrollHeight;

            // app.js (berisi Echo) dimuat sebagai module yang ditunda, jadi
            // window.Echo baru tersedia setelah event "load".
            window.addEventListener('load', () => {
                if (window.Echo && ticketId) {
                    window.Echo.private(`support-ticket.${ticketId}`)
                        .listen('.support.message', (msg) => {
                            appendMessage({ ...msg, is_mine: msg.sender_id === currentUserId });
                        });

                    setInterval(poll, 15000);
                } else {
                    setInterval(poll, 5000);
                }
            });
        })();
    </script>
</x-app-layout>
