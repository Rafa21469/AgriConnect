{{--
    Dialog konfirmasi global bertema AgriConnect.
    Pengganti `window.confirm()` bawaan browser ("localhost says ...").

    Cara pakai:
    1. Form  : tambahkan atribut `data-confirm="Pesan konfirmasi"` pada <form>.
               Opsi: data-confirm-title, data-confirm-ok, data-confirm-variant="danger|primary".
    2. Script: `if (! await window.confirmDialog({ message, title, okText, variant })) return;`

    Komponen ini cukup di-include sekali pada layout (lihat layouts/app.blade.php).
--}}
<div
    x-data="confirmDialog()"
    x-on:keydown.escape.window="open && cancel()"
    class="relative z-[60]"
>
    <template x-teleport="body">
        <div x-show="open" class="fixed inset-0 z-[60] flex items-center justify-center px-4 py-6" style="display: none;">
            {{-- Overlay --}}
            <div
                x-show="open"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-on:click="cancel()"
                class="absolute inset-0 bg-zinc-900/50 backdrop-blur-sm"
            ></div>

            {{-- Panel --}}
            <div
                x-show="open"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-3 scale-95"
                role="dialog"
                aria-modal="true"
                class="relative w-full max-w-md overflow-hidden rounded-2xl bg-white dark:bg-zinc-900 shadow-2xl ring-1 ring-black/5 dark:ring-white/10"
            >
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        {{-- Ikon --}}
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full"
                            :class="variant === 'danger'
                                ? 'bg-red-100 text-red-600 dark:bg-red-500/15 dark:text-red-400'
                                : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400'"
                        >
                            <svg x-show="variant === 'danger'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <svg x-show="variant !== 'danger'" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1 pt-0.5">
                            <h3 class="text-base font-semibold text-zinc-900 dark:text-zinc-100" x-text="title"></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-600 dark:text-zinc-400" x-text="message"></p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            x-on:click="cancel()"
                            class="inline-flex justify-center rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 px-4 py-2.5 text-sm font-medium text-zinc-700 dark:text-zinc-200 transition hover:bg-zinc-50 dark:hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-400/40"
                            x-text="cancelText"
                        ></button>
                        <button
                            type="button"
                            x-ref="okButton"
                            x-on:click="confirm()"
                            class="inline-flex justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-zinc-900"
                            :class="variant === 'danger'
                                ? 'bg-red-600 hover:bg-red-700 focus:ring-red-500/50'
                                : 'bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500/50'"
                            x-text="okText"
                        ></button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function confirmDialog() {
        return {
            open: false,
            title: 'Konfirmasi',
            message: '',
            okText: 'Ya, lanjutkan',
            cancelText: 'Batal',
            variant: 'danger',
            _resolve: null,

            init() {
                // Promise-based helper untuk dipanggil dari mana saja.
                window.confirmDialog = (opts = {}) => {
                    return new Promise((resolve) => {
                        this.title = opts.title ?? 'Konfirmasi';
                        this.message = opts.message ?? '';
                        this.okText = opts.okText ?? 'Ya, lanjutkan';
                        this.cancelText = opts.cancelText ?? 'Batal';
                        this.variant = opts.variant ?? 'danger';
                        this._resolve = resolve;
                        this.open = true;
                        this.$nextTick(() => this.$refs.okButton?.focus());
                    });
                };

                // Intersepsi otomatis semua form dengan atribut data-confirm.
                document.addEventListener('submit', async (e) => {
                    const form = e.target;
                    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;
                    if (form.dataset.confirmed === 'true') { form.removeAttribute('data-confirmed'); return; }

                    e.preventDefault();
                    const ok = await window.confirmDialog({
                        message: form.getAttribute('data-confirm'),
                        title: form.getAttribute('data-confirm-title') ?? 'Konfirmasi',
                        okText: form.getAttribute('data-confirm-ok') ?? undefined,
                        variant: form.getAttribute('data-confirm-variant') ?? 'danger',
                    });
                    if (ok) {
                        form.dataset.confirmed = 'true';
                        form.requestSubmit ? form.requestSubmit() : form.submit();
                    }
                }, true);
            },

            confirm() { this.open = false; this._resolve?.(true); this._resolve = null; },
            cancel() { this.open = false; this._resolve?.(false); this._resolve = null; },
        };
    }
</script>
