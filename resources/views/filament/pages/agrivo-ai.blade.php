<x-filament-panels::page>
    @php
        $user = \Filament\Facades\Filament::auth()->user();
        $userAvatarUrl = $user?->avatarUrl();
        $userName = $user?->name ?? 'Admin';
    @endphp

    <div
        x-data="{
            messages: [{ role: 'assistant', text: 'Halo, saya Agrivo AI. Tanyakan ringkasan stok, penjualan, produk terlaris, atau aktivitas marketplace AgriConnect.' }],
            prompt: '',
            loading: false,
            userAvatarUrl: @js($userAvatarUrl),
            userName: @js($userName),
            quickPrompts: [
                'Rangkum total produk dan stok yang perlu dipantau.',
                'Bagaimana tren penjualan platform bulan ini?',
                'Produk apa yang paling laris saat ini?'
            ],
            scrollDown() {
                this.$nextTick(() => {
                    if (this.$refs.messages) {
                        this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
                    }
                });
            },
            ask(text) {
                const value = (text ?? this.prompt).trim();
                if (!value || this.loading) return;

                this.messages.push({ role: 'user', text: value });
                this.prompt = '';
                this.loading = true;
                this.messages.push({ role: 'assistant', text: 'Agrivo AI sedang mengetik...' });
                this.scrollDown();
                const idx = this.messages.length - 1;

                fetch(@js(route('agrivo-ai.chat')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @js(csrf_token()),
                    },
                    body: JSON.stringify({ prompt: value }),
                })
                .then(async (res) => {
                    const data = await res.json().catch(() => ({}));
                    this.messages[idx].text = res.ok
                        ? (data.reply || 'Agrivo AI tidak memberikan balasan.')
                        : (data.message || 'Agrivo AI gagal merespons. Coba lagi nanti.');
                })
                .catch(() => {
                    this.messages[idx].text = 'Terjadi kesalahan koneksi ke Agrivo AI. Periksa koneksi dan coba lagi.';
                })
                .finally(() => {
                    this.loading = false;
                    this.scrollDown();
                });
            }
        }"
        class="agrivo-wrap"
    >
        <div class="agrivo-card">
            <div class="agrivo-header">
                <p class="agrivo-header__eyebrow">Panel Admin</p>
                <h2 class="agrivo-header__title">Agrivo AI</h2>
                <p class="agrivo-header__desc">
                    Asisten percakapan untuk membaca data platform: produk, stok, penjualan, dan aktivitas marketplace AgriConnect.
                </p>
            </div>

            <div x-ref="messages" class="agrivo-messages">
                <template x-for="(m, i) in messages" :key="i">
                    <div :class="m.role === 'user' ? 'agrivo-row agrivo-row--user' : 'agrivo-row'">
                        <template x-if="m.role !== 'user'">
                            <div class="agrivo-avatar agrivo-avatar--ai">AI</div>
                        </template>
                        <div
                            x-text="m.text"
                            :class="m.role === 'user' ? 'agrivo-msg agrivo-msg--user' : 'agrivo-msg agrivo-msg--ai'"
                        ></div>
                        <template x-if="m.role === 'user' && userAvatarUrl">
                            <img :src="userAvatarUrl" :alt="`Foto profil ${userName}`" class="agrivo-avatar agrivo-avatar--image">
                        </template>
                        <template x-if="m.role === 'user' && ! userAvatarUrl">
                            <div class="agrivo-avatar agrivo-avatar--user" x-text="(userName || '?').charAt(0).toUpperCase()"></div>
                        </template>
                    </div>
                </template>
            </div>

            <form @submit.prevent="ask()" class="agrivo-form" x-data="{ focused: false }">
                <input
                    x-model="prompt"
                    :disabled="loading"
                    type="text"
                    autocomplete="off"
                    placeholder="Tulis pertanyaan..."
                    class="agrivo-input"
                    @focus="focused = true"
                    @blur="focused = false"
                >
                <button
                    type="submit"
                    :disabled="loading"
                    :class="{ 'agrivo-send--loading': loading, 'agrivo-send--active': !loading && (prompt.trim().length > 0 || focused) }"
                    class="agrivo-send"
                    aria-label="Kirim"
                    title="Kirim"
                >
                    {!! file_get_contents(resource_path('icons/send.svg')) !!}
                </button>
            </form>
        </div>

        <aside class="agrivo-aside">
            <div class="agrivo-panel">
                <h3 class="agrivo-panel__title">Topik cepat</h3>
                <div class="agrivo-panel__list">
                    <template x-for="(p, i) in quickPrompts" :key="i">
                        <button
                            type="button"
                            @click="ask(p)"
                            :disabled="loading"
                            x-text="p"
                            class="agrivo-quick"
                        ></button>
                    </template>
                </div>
            </div>
        </aside>
    </div>

    <style>
        .agrivo-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: flex-start;
        }

        /* Kartu chat utama */
        .agrivo-card {
            flex: 1 1 520px;
            min-width: 0;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 18px 45px rgba(6, 78, 59, 0.12);
        }

        .dark .agrivo-card {
            border-color: rgba(255, 255, 255, 0.1);
            background: #1f2937;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);
        }

        /* Header hijau (sama di kedua mode) */
        .agrivo-header {
            background: linear-gradient(90deg, #047857, #10b981);
            padding: 20px 22px;
            color: #fff;
        }

        .agrivo-header__eyebrow {
            margin: 0;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #d1fae5;
        }

        .agrivo-header__title {
            margin: 6px 0 0;
            font-size: 22px;
            font-weight: 800;
        }

        .agrivo-header__desc {
            margin: 8px 0 0;
            font-size: 13px;
            line-height: 1.6;
            color: #ecfdf5;
            max-width: 640px;
        }

        /* Area pesan */
        .agrivo-messages {
            height: 480px;
            overflow-y: auto;
            background: #ffffff;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .dark .agrivo-messages {
            background: #111827;
        }

        .agrivo-row {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .agrivo-row--user {
            justify-content: flex-end;
        }

        .agrivo-avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 12px;
            color: #fff;
            font-weight: 800;
            font-size: 13px;
        }

        .agrivo-avatar--ai {
            background: #059669;
        }

        .agrivo-avatar--user {
            background: #0f172a;
        }

        .agrivo-avatar--image {
            object-fit: cover;
        }

        .dark .agrivo-avatar--user {
            background: #475569;
        }

        .agrivo-msg {
            max-width: 80%;
            padding: 11px 15px;
            border-radius: 14px;
            font-size: 14px;
            line-height: 1.55;
        }

        .agrivo-msg--user {
            border-top-right-radius: 4px;
            background: #059669;
            color: #fff;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.2);
        }

        .agrivo-msg--ai {
            border-top-left-radius: 4px;
            background: #fff;
            border: 1px solid #d1fae5;
            color: #334155;
            box-shadow: 0 4px 10px rgba(6, 78, 59, 0.05);
        }

        .dark .agrivo-msg--ai {
            background: #374151;
            border-color: rgba(255, 255, 255, 0.08);
            color: #e5e7eb;
        }

        /* Form input */
        .agrivo-form {
            position: relative;
            border-top: 1px solid #d1fae5;
            background: #fff;
            padding: 16px;
        }

        .dark .agrivo-form {
            border-top-color: rgba(255, 255, 255, 0.08);
            background: #1f2937;
        }

        .agrivo-input {
            width: 100%;
            min-height: 48px;
            border: 1px solid #a7f3d0;
            border-radius: 9999px;
            padding: 0 56px 0 16px;
            font-size: 14px;
            color: #0f172a;
            background: #fff;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
        }

        .dark .agrivo-input {
            border-color: rgba(255, 255, 255, 0.12);
            background: #111827;
            color: #f3f4f6;
        }

        .agrivo-send {
            position: absolute;
            right: 22px;
            top: 50%;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
            height: 36px;
            width: 36px;
            border: 1px solid #a7f3d0;
            border-radius: 9999px;
            background: #fff;
            color: #059669;
            cursor: pointer;
            box-shadow: 0 1px 4px rgba(5, 150, 105, 0.12);
            transition: background-color .15s, color .15s, border-color .15s;
            appearance: none;
            -webkit-appearance: none;
        }

        .agrivo-send svg {
            height: 18px;
            width: 18px;
        }

        .agrivo-send--active {
            border-color: transparent;
            background: #059669;
            color: #fff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        }

        .agrivo-send--loading {
            border-color: transparent;
            background: #6ee7b7;
            color: #065f46;
            cursor: not-allowed;
            box-shadow: none;
        }

        /* Panel samping */
        .agrivo-aside {
            flex: 1 1 280px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .agrivo-panel {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #ffffff;
            padding: 18px;
            box-shadow: 0 18px 45px rgba(6, 78, 59, 0.08);
        }

        .dark .agrivo-panel {
            border-color: rgba(255, 255, 255, 0.1);
            background: #1f2937;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.3);
        }

        .agrivo-panel__title {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .dark .agrivo-panel__title {
            color: #f3f4f6;
        }

        .agrivo-panel__list {
            margin-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .agrivo-quick {
            width: 100%;
            text-align: left;
            border: 1px solid #d1fae5;
            border-radius: 12px;
            background: #ecfdf5;
            padding: 11px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #047857;
            cursor: pointer;
        }

        .dark .agrivo-quick {
            border-color: rgba(16, 185, 129, 0.2);
            background: rgba(16, 185, 129, 0.1);
            color: #34d399;
        }
    </style>
</x-filament-panels::page>
