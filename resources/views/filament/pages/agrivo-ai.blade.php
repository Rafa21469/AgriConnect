<x-filament-panels::page>
    <div
        x-data="{
            messages: [{ role: 'assistant', text: 'Halo, saya Agrivo AI. Tanyakan ringkasan stok, penjualan, produk terlaris, atau aktivitas marketplace AgriConnect.' }],
            prompt: '',
            loading: false,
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
        style="display:flex; flex-wrap:wrap; gap:20px; align-items:flex-start;"
    >
        <div style="flex:1 1 520px; min-width:0; overflow:hidden; border:1px solid #a7f3d0; border-radius:16px; background:#fff; box-shadow:0 18px 45px rgba(6,78,59,0.12);">
            <div style="background:linear-gradient(90deg,#047857,#10b981); padding:20px 22px; color:#fff;">
                <p style="margin:0; font-size:12px; font-weight:800; letter-spacing:0.06em; text-transform:uppercase; color:#d1fae5;">Panel Admin</p>
                <h2 style="margin:6px 0 0; font-size:22px; font-weight:800;">Agrivo AI</h2>
                <p style="margin:8px 0 0; font-size:13px; line-height:1.6; color:#ecfdf5; max-width:640px;">
                    Asisten percakapan untuk membaca data platform: produk, stok, penjualan, dan aktivitas marketplace AgriConnect.
                </p>
            </div>

            <div x-ref="messages" style="height:480px; overflow-y:auto; background:linear-gradient(#ecfdf5,#fff); padding:20px; display:flex; flex-direction:column; gap:16px;">
                <template x-for="(m, i) in messages" :key="i">
                    <div :style="m.role === 'user' ? 'display:flex; gap:12px; justify-content:flex-end; align-items:flex-start;' : 'display:flex; gap:12px; align-items:flex-start;'">
                        <template x-if="m.role !== 'user'">
                            <div style="display:grid; place-items:center; width:40px; height:40px; flex-shrink:0; border-radius:12px; background:#059669; color:#fff; font-weight:800; font-size:13px;">AI</div>
                        </template>
                        <div
                            x-text="m.text"
                            :style="m.role === 'user'
                                ? 'max-width:80%; padding:11px 15px; border-radius:14px; border-top-right-radius:4px; background:#059669; color:#fff; font-size:14px; line-height:1.55; box-shadow:0 4px 10px rgba(5,150,105,0.2);'
                                : 'max-width:80%; padding:11px 15px; border-radius:14px; border-top-left-radius:4px; background:#fff; border:1px solid #d1fae5; color:#334155; font-size:14px; line-height:1.55; box-shadow:0 4px 10px rgba(6,78,59,0.05);'"
                        ></div>
                        <template x-if="m.role === 'user'">
                            <div style="display:grid; place-items:center; width:40px; height:40px; flex-shrink:0; border-radius:12px; background:#0f172a; color:#fff; font-weight:800; font-size:13px;">U</div>
                        </template>
                    </div>
                </template>
            </div>

            <form @submit.prevent="ask()" style="border-top:1px solid #d1fae5; background:#fff; padding:16px; display:flex; gap:12px; flex-wrap:wrap;">
                <input
                    x-model="prompt"
                    :disabled="loading"
                    type="text"
                    autocomplete="off"
                    placeholder="Tulis pertanyaan untuk Agrivo AI..."
                    style="flex:1 1 220px; min-height:48px; border:1px solid #a7f3d0; border-radius:12px; padding:0 16px; font-size:14px; color:#0f172a; outline:none;"
                >
                <button
                    type="submit"
                    :disabled="loading"
                    :style="loading
                        ? 'min-height:48px; padding:0 22px; border:0; border-radius:12px; background:#6ee7b7; color:#065f46; font-size:14px; font-weight:800; cursor:not-allowed;'
                        : 'min-height:48px; padding:0 22px; border:0; border-radius:12px; background:#059669; color:#fff; font-size:14px; font-weight:800; cursor:pointer; box-shadow:0 6px 16px rgba(5,150,105,0.25);'"
                >
                    <span x-text="loading ? 'Mengirim...' : 'Kirim'"></span>
                </button>
            </form>
        </div>

        <aside style="flex:1 1 280px; display:flex; flex-direction:column; gap:16px;">
            <div style="border:1px solid #a7f3d0; border-radius:16px; background:#fff; padding:18px; box-shadow:0 18px 45px rgba(6,78,59,0.08);">
                <h3 style="margin:0; font-size:16px; font-weight:800; color:#0f172a;">Topik cepat</h3>
                <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
                    <template x-for="(p, i) in quickPrompts" :key="i">
                        <button
                            type="button"
                            @click="ask(p)"
                            :disabled="loading"
                            x-text="p"
                            style="width:100%; text-align:left; border:1px solid #d1fae5; border-radius:12px; background:#ecfdf5; padding:11px 14px; font-size:13px; font-weight:700; color:#047857; cursor:pointer;"
                        ></button>
                    </template>
                </div>
            </div>
        </aside>
    </div>
</x-filament-panels::page>
