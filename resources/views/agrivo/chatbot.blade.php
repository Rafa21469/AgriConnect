@php
    $panelLabel = $panelLabel ?? 'AgriConnect';
    $backRoute = $backRoute ?? null;
    $backLabel = $backLabel ?? 'Kembali';
    $user = auth()->user();
    $userAvatarUrl = $user?->avatarUrl();
    $userName = $user?->name ?? 'Pengguna';

    $quickPrompts = [
        'Rekomendasikan komoditas yang stoknya perlu dipantau hari ini.',
        'Bantu rangkum tren penjualan platform bulan ini.',
        'Apa yang harus dicek sebelum produk diterbitkan?',
    ];
@endphp

<section class="border-b border-slate-100 pb-5 dark:border-slate-100">
    @if ($backRoute)
        <a href="{{ $backRoute }}"
            class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-slate-500">{{ $backLabel }}</a>
    @endif

    <div class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-bold uppercase text-slate-900 dark:text-slate-100">{{ $panelLabel }}</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-900">Agrivo AI</h1>
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-500">
                Asisten percakapan untuk membantu membaca data pertanian, produk, stok, dan aktivitas marketplace
                AgriConnect.
            </p>
        </div>

    </div>
</section>

<section class="mt-6 grid gap-5 xl:grid-cols-[1fr_340px]">
    <div
        class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
        <div id="agrivo-messages"
            class="flex h-[520px] flex-col gap-4 overflow-y-auto bg-gradient-to-b from-emerald-50/80 to-white p-5 dark:from-emerald-50/80 dark:to-white">
            <div class="flex items-start gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-lg text-white">AI
                </div>
                <div
                    class="max-w-[80%] rounded-2xl rounded-tl-sm border border-emerald-100 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm shadow-emerald-900/5">
                    Halo, saya Agrivo AI. Tanyakan ringkasan stok, penjualan, wilayah aktif, atau ide pengelolaan
                    komoditas di AgriConnect.
                </div>
            </div>
        </div>

        <form id="agrivo-form" class="border-t border-emerald-100 bg-white p-4 dark:border-emerald-100 dark:bg-white">
            <div class="relative">
                <input id="agrivo-input" type="text"
                    class="min-h-12 w-full appearance-none rounded-full border-emerald-100 bg-white py-3 pl-4 pr-14 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition [color-scheme:light] placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    placeholder="Tulis pertanyaan..." autocomplete="off">
                <button type="submit" id="agrivo-send" aria-label="Kirim" title="Kirim"
                    class="absolute right-1.5 top-1/2 grid h-9 w-9 -translate-y-1/2 appearance-none place-items-center rounded-full border border-emerald-200 bg-white text-emerald-600 shadow-sm transition [color-scheme:light] focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">{!! file_get_contents(resource_path('icons/send.svg')) !!}</span>
                </button>
            </div>
        </form>
    </div>

    <aside class="space-y-5">
        <div
            class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
            <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Topik cepat</h2>
            <div class="mt-4 space-y-3">
                @foreach ($quickPrompts as $prompt)
                    <button type="button" data-agrivo-prompt="{{ $prompt }}"
                        class="w-full rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-left text-sm font-bold text-emerald-800 transition hover:border-emerald-300 hover:bg-emerald-100 dark:border-emerald-100 dark:bg-emerald-50 dark:text-emerald-800 dark:hover:bg-emerald-100">
                        {{ $prompt }}
                    </button>
                @endforeach
            </div>
        </div>
    </aside>
</section>

<script>
    (() => {
        const form = document.getElementById('agrivo-form');
        const input = document.getElementById('agrivo-input');
        const messages = document.getElementById('agrivo-messages');
        const submitButton = form ? form.querySelector('button[type="submit"]') : null;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const userAvatarUrl = @js($userAvatarUrl);
        const userName = @js($userName);

        if (!form || !input || !messages || form.dataset.ready === 'true') {
            return;
        }

        form.dataset.ready = 'true';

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

        function appendMessage(author, text) {
            const row = document.createElement('div');
            row.className = author === 'user' ? 'flex items-start justify-end gap-3' : 'flex items-start gap-3';

            const bubble = document.createElement('div');
            bubble.className = author === 'user'
                ? 'max-w-[80%] rounded-2xl rounded-tr-sm bg-emerald-600 px-4 py-3 text-sm leading-6 text-white shadow-sm shadow-emerald-900/20'
                : 'max-w-[80%] rounded-2xl rounded-tl-sm border border-emerald-100 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm shadow-emerald-900/5';
            bubble.textContent = text;

            const avatar = buildAvatar(author);

            if (author === 'user') {
                row.appendChild(bubble);
                row.appendChild(avatar);
            } else {
                row.appendChild(avatar);
                row.appendChild(bubble);
            }

            messages.appendChild(row);
            messages.scrollTop = messages.scrollHeight;

            return bubble;
        }

        function buildAvatar(author) {
            if (author === 'user' && userAvatarUrl) {
                const avatar = document.createElement('img');
                avatar.src = userAvatarUrl;
                avatar.alt = `Foto profil ${userName}`;
                avatar.className = 'h-10 w-10 shrink-0 rounded-2xl object-cover';

                return avatar;
            }

            const avatar = document.createElement('div');
            avatar.className = author === 'user'
                ? 'grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-slate-900 text-sm font-bold text-white'
                : 'grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-lg text-white';
            avatar.textContent = author === 'user' ? (userName || '?').charAt(0).toUpperCase() : 'AI';

            return avatar;
        }

        async function submitQuestion(question) {
            const value = question.trim();

            if (!value) {
                return;
            }

            appendMessage('user', value);
            input.value = '';
            updateSendButtonState();
            input.disabled = true;
            if (submitButton) submitButton.disabled = true;

            const thinkingBubble = appendMessage('assistant', 'Agrivo AI sedang mengetik...');

            try {
                const response = await fetch('{{ route('agrivo-ai.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken ?? '',
                    },
                    body: JSON.stringify({ prompt: value }),
                });

                const data = await response.json();

                if (!response.ok) {
                    thinkingBubble.textContent = data.message || 'Agrivo AI gagal merespons. Coba lagi nanti.';
                    return;
                }

                thinkingBubble.textContent = data.reply || 'Agrivo AI tidak memberikan balasan.';
            } catch (error) {
                thinkingBubble.textContent = 'Terjadi kesalahan koneksi ke Agrivo AI. Periksa koneksi internet dan coba lagi.';
            } finally {
                input.disabled = false;
                if (submitButton) submitButton.disabled = false;
                input.focus();
            }
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitQuestion(input.value);
        });

        document.querySelectorAll('[data-agrivo-prompt]').forEach((button) => {
            button.addEventListener('click', () => submitQuestion(button.dataset.agrivoPrompt || ''));
        });
    })();
</script>