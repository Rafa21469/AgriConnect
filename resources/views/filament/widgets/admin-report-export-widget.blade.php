<x-filament-widgets::widget>
    <div x-data="{ open: false, action: null, label: '' }">
        <x-filament::section
            icon="lucide-file-text"
            heading="Laporan Pendapatan Admin"
            description="Unduh rekap biaya layanan dari transaksi terbayar."
        >
            <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
                <x-filament::button
                    type="button"
                    icon="lucide-sheet"
                    color="primary"
                    x-on:click="action = '{{ route('admin.revenue.export.csv') }}'; label = 'CSV'; open = true"
                >
                    Export CSV
                </x-filament::button>

                <x-filament::button
                    type="button"
                    icon="lucide-file-text"
                    color="gray"
                    x-on:click="action = '{{ route('admin.revenue.export.pdf') }}'; label = 'PDF'; open = true"
                >
                    Export PDF
                </x-filament::button>
            </div>
        </x-filament::section>

        {{-- Modal konfirmasi ekspor --}}
        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            x-on:keydown.escape.window="open = false"
            x-on:click.self="open = false"
            class="export-modal-overlay"
        >
            <div class="export-modal-card" x-transition>
                <div class="export-modal-icon"><x-app-icon name="send.svg" /></div>
                <h3 class="export-modal-title">Ekspor Laporan Pendapatan Admin</h3>
                <p class="export-modal-text">
                    Apakah Anda ingin mengekspor data ke
                    <span class="export-modal-format" x-text="label"></span>?
                </p>
                <div class="export-modal-actions">
                    <button type="button" class="export-btn export-btn--cancel" x-on:click="open = false">
                        Batal
                    </button>
                    <a :href="action" x-on:click="open = false" class="export-btn export-btn--confirm">
                        Ya, ekspor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }

        .export-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.5);
        }

        .export-modal-card {
            width: 100%;
            max-width: 24rem;
            padding: 1.5rem;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            text-align: center;
        }

        .export-modal-icon {
            width: 3.5rem;
            height: 3.5rem;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #059669;
            border-radius: 1rem;
            background: #ecfdf5;
        }

        .export-modal-icon svg {
            width: 1.75rem;
            height: 1.75rem;
        }

        .export-modal-title {
            margin-top: 1rem;
            font-size: 1.125rem;
            font-weight: 700;
            color: #020617;
        }

        .export-modal-text {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: #64748b;
        }

        .export-modal-format {
            font-weight: 700;
            color: #047857;
        }

        .export-modal-actions {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.75rem;
        }

        .export-btn {
            flex: 1;
            padding: 0.625rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 700;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .export-btn--cancel {
            border: 1px solid #e2e8f0;
            background: transparent;
            color: #475569;
        }

        .export-btn--cancel:hover {
            background: #f8fafc;
        }

        .export-btn--confirm {
            border: 1px solid transparent;
            background: #059669;
            color: #ffffff;
            text-decoration: none;
            box-shadow: 0 10px 15px -3px rgba(5, 150, 105, 0.25);
        }

        .export-btn--confirm:hover {
            background: #10b981;
        }

        /* Dark mode (mengikuti kelas .dark milik Filament) */
        .dark .export-modal-card {
            background: #1f2937;
        }

        .dark .export-modal-icon {
            background: rgba(16, 185, 129, 0.12);
        }

        .dark .export-modal-title {
            color: #f8fafc;
        }

        .dark .export-modal-text {
            color: #94a3b8;
        }

        .dark .export-modal-format {
            color: #34d399;
        }

        .dark .export-btn--cancel {
            border-color: rgba(255, 255, 255, 0.15);
            color: #cbd5e1;
        }

        .dark .export-btn--cancel:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</x-filament-widgets::widget>
