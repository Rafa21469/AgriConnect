<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Riwayat Penjualan via Gapoktan</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Seluruh hasil penjualan produk Anda melalui gapoktan, setelah dipotong komisi.</p>
                </section>

                {{-- Ringkasan --}}
                <section class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                        <p class="text-xs font-bold uppercase text-emerald-700 dark:text-emerald-400">Hasil Bersih Diterima</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($gapoktanNetTotal ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Dari {{ $gapoktanSalesCount ?? 0 }} penjualan via gapoktan</p>
                    </div>
                    <div class="rounded-2xl bg-amber-50 p-4 dark:bg-amber-500/10">
                        <p class="text-xs font-bold uppercase text-amber-700 dark:text-amber-400">Total Komisi Gapoktan</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($gapoktanKomisiTotal ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Terkumpul di kas gapoktan</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                        <p class="text-xs font-bold uppercase text-slate-500 dark:text-zinc-400">Total Penjualan Kotor</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($gapoktanGrossTotal ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Sebelum potongan komisi</p>
                    </div>
                </section>

                <div class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/60 px-4 py-3 text-sm dark:border-zinc-700 dark:bg-emerald-500/10">
                    <span class="font-semibold text-slate-600 dark:text-zinc-300">Rp {{ number_format($gapoktanGrossTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="text-slate-400 dark:text-zinc-500">kotor</span>
                    <span class="text-slate-400 dark:text-zinc-500">−</span>
                    <span class="font-semibold text-amber-700 dark:text-amber-400">Rp {{ number_format($gapoktanKomisiTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="text-slate-400 dark:text-zinc-500">komisi</span>
                    <span class="text-slate-400 dark:text-zinc-500">=</span>
                    <span class="font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($gapoktanNetTotal ?? 0, 0, ',', '.') }}</span>
                    <span class="text-slate-400 dark:text-zinc-500">bersih diterima</span>
                </div>

                {{-- Daftar paginated --}}
                <section class="mt-5">
                    @forelse ($disbursements as $disbursement)
                        @php
                            $trx = $disbursement->transaction;
                            $produk = $trx?->customerOrder?->product;
                        @endphp
                        <div class="mb-3 flex flex-col gap-3 rounded-2xl border border-amber-100 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $produk->nama_produk ?? 'Produk dihapus' }}</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                                    {{ $disbursement->gapoktan->nama_gapoktan ?? 'Gapoktan' }} ·
                                    {{ optional($disbursement->created_at)->format('d M Y, H:i') }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-4 text-right">
                                <div>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500">Kotor</p>
                                    <p class="text-sm font-semibold text-slate-600 dark:text-zinc-300">Rp {{ number_format($trx->gross_amount ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-amber-500">Komisi{{ $trx ? ' ' . rtrim(rtrim(number_format((float) $trx->komisi_persen, 2, '.', ''), '0'), '.') . '%' : '' }}</p>
                                    <p class="text-sm font-semibold text-amber-700 dark:text-amber-400">- Rp {{ number_format($trx->komisi_amount ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-600 dark:text-emerald-400">Diterima</p>
                                    <p class="text-base font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-amber-200 bg-amber-50/70 p-6 dark:border-zinc-700 dark:bg-amber-500/10">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-emerald-600 shadow-sm dark:bg-zinc-900 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="wheat.svg" /></div>
                                <div>
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada penjualan via gapoktan</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Hasil penjualan produk yang Anda terbitkan lewat gapoktan akan muncul di sini.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse

                    @if ($disbursements->hasPages())
                        <div class="mt-5">{{ $disbursements->links() }}</div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
