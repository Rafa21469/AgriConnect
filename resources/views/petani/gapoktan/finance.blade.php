<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.gapoktan.show', $gapoktan) }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Gapoktan</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Keuangan — {{ $gapoktan->nama_gapoktan }}</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Ringkasan kas komisi, transaksi penjualan via gapoktan, dan rekap hasil bersih anggota.</p>
                </section>

                {{-- Kartu ringkasan --}}
                <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-md shadow-amber-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-amber-700 dark:text-amber-400">Kas Komisi</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($totals->komisi ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Terkumpul di kas gapoktan</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-emerald-700 dark:text-emerald-400">Hasil Bersih Disalurkan</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($netDisalurkan ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Diterima para anggota</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-md shadow-slate-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-slate-500 dark:text-zinc-400">Penjualan Kotor</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($totals->gross ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Sebelum potongan komisi</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-md shadow-slate-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-slate-500 dark:text-zinc-400">Jumlah Transaksi</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">{{ number_format($totals->cnt ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Penjualan via gapoktan</p>
                    </div>
                </section>

                <section class="mt-6 grid gap-5 xl:grid-cols-[1fr_360px]">
                    {{-- Riwayat transaksi --}}
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Riwayat Transaksi</h2>
                        <p class="text-sm text-slate-500 dark:text-zinc-400">Setiap penjualan produk anggota melalui gapoktan beserta komisinya.</p>

                        <div class="mt-4 space-y-3">
                            @forelse ($transactions as $trx)
                                @php
                                    $order = $trx->customerOrder;
                                    $produk = $order?->product;
                                @endphp
                                <div class="flex flex-col gap-3 rounded-2xl border border-slate-100 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $produk->nama_produk ?? 'Produk dihapus' }}</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                                            {{ $order?->seller?->name ?? 'Anggota' }} · {{ optional($trx->created_at)->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-4 text-right">
                                        <div>
                                            <p class="text-xs text-slate-400 dark:text-zinc-500">Kotor</p>
                                            <p class="text-sm font-semibold text-slate-600 dark:text-zinc-300">Rp {{ number_format($trx->gross_amount, 0, ',', '.') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-amber-500">Komisi {{ rtrim(rtrim(number_format((float) $trx->komisi_persen, 2, '.', ''), '0'), '.') }}%</p>
                                            <p class="text-sm font-semibold text-amber-700 dark:text-amber-400">+ Rp {{ number_format($trx->komisi_amount, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 text-center dark:border-zinc-700 dark:bg-emerald-500/10">
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada transaksi</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Transaksi penjualan via gapoktan akan muncul di sini setelah pembayaran berhasil.</p>
                                </div>
                            @endforelse
                        </div>

                        @if ($transactions->hasPages())
                            <div class="mt-5">{{ $transactions->links() }}</div>
                        @endif
                    </div>

                    {{-- Rekap per anggota --}}
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Pendapatan Anggota</h2>
                        <p class="text-sm text-slate-500 dark:text-zinc-400">Total hasil bersih yang diterima tiap anggota.</p>

                        <div class="mt-4 space-y-3">
                            @forelse ($perMember as $row)
                                <div class="flex items-center justify-between gap-3 rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $row->nama }}</p>
                                        <p class="text-xs text-slate-500 dark:text-zinc-400">{{ $row->cnt }} penjualan</p>
                                    </div>
                                    <p class="shrink-0 font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($row->net, 0, ',', '.') }}</p>
                                </div>
                            @empty
                                <p class="rounded-2xl border border-dashed border-slate-200 p-4 text-center text-sm text-slate-500 dark:border-zinc-700 dark:text-zinc-400">Belum ada pendapatan anggota.</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
