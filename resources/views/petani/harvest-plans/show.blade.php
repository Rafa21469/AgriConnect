<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
            <div class="mb-6 flex flex-col gap-4 border-b border-slate-100 pb-5 dark:border-zinc-800 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('petani.harvest-plans.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Rencana Panen</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">{{ $harvestPlan->komoditas }}</h1>
                </div>
                <a href="{{ route('petani.harvest-plans.edit', $harvestPlan) }}" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                    Edit Rencana Panen
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
                <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                    @if ($harvestPlan->foto)
                        <x-image-preview :src="$harvestPlan->foto_url" :alt="$harvestPlan->komoditas" class="h-80 w-full" />
                    @else
                        <div class="grid h-80 w-full place-items-center bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-20 [&>svg]:w-20"><x-app-icon name="wheat.svg" /></div>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Luas Lahan</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ number_format($harvestPlan->luas_lahan_m2, 0, ',', '.') }} m²</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Estimasi Volume</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ number_format($harvestPlan->estimasi_volume_kg, 0, ',', '.') }} Kg</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Estimasi Tanggal Panen</p>
                            <p class="mt-1 font-bold text-slate-950 dark:text-zinc-50">{{ $harvestPlan->estimasi_tanggal_panen->format('d M Y') }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Status</p>
                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $harvestPlan->statusBadgeClasses() }}">
                                {{ $harvestPlan->statusLabel() }}
                            </span>
                        </div>
                        @if ($harvestPlan->volume_aktual_kg !== null)
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800 sm:col-span-2">
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Volume Aktual Hasil Panen</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-zinc-50">{{ number_format($harvestPlan->volume_aktual_kg, 0, ',', '.') }} Kg</p>
                            </div>
                        @endif
                        @if ($harvestPlan->gapoktan)
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800 sm:col-span-2">
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Gapoktan Terkait</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-zinc-50">{{ $harvestPlan->gapoktan->nama_gapoktan }}</p>
                            </div>
                        @endif
                    </div>

                    @if ($incomeProjection)
                        @php
                            $confBadge = match ($incomeProjection['confidence']) {
                                'tinggi' => 'bg-emerald-100 text-emerald-800',
                                'sedang' => 'bg-amber-100 text-amber-800',
                                default => 'bg-slate-200 text-slate-700',
                            };
                        @endphp
                        <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50/60 p-5 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="font-bold text-emerald-800 dark:text-emerald-400">Proyeksi Pendapatan Panen</h2>
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $confBadge }}">Keyakinan {{ $incomeProjection['confidence'] }}</span>
                            </div>
                            <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-zinc-100">
                                Rp{{ number_format($incomeProjection['income']['min'], 0, ',', '.') }} – Rp{{ number_format($incomeProjection['income']['max'], 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">
                                Median Rp{{ number_format($incomeProjection['income']['median'], 0, ',', '.') }} ·
                                harga pasar Rp{{ number_format($incomeProjection['per_kg']['min'], 0, ',', '.') }}–Rp{{ number_format($incomeProjection['per_kg']['max'], 0, ',', '.') }}/kg ·
                                dari {{ $incomeProjection['sample_size'] }} {{ $incomeProjection['basis'] === 'transaksi' ? 'transaksi terbayar' : 'listing aktif' }}
                            </p>
                            <p class="mt-2 text-[11px] text-slate-400 dark:text-zinc-500">Perkiraan otomatis dari harga pasar di platform × estimasi volume. Bukan jaminan harga jual.</p>
                        </div>
                    @endif

                    <div class="mt-6">
                        <h2 class="font-bold text-slate-950 dark:text-zinc-50">Catatan</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-zinc-400">{{ $harvestPlan->catatan ?: 'Tidak ada catatan.' }}</p>
                    </div>

                    <div class="mt-6 border-t border-emerald-100 pt-5 text-sm text-slate-500 dark:border-zinc-800 dark:text-zinc-400">
                        Dibuat pada {{ $harvestPlan->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
