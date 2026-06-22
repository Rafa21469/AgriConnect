<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
            <div class="mb-6 flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('petani.harvest-plans.index') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Rencana Panen</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">{{ $harvestPlan->komoditas }}</h1>
                </div>
                <a href="{{ route('petani.harvest-plans.edit', $harvestPlan) }}" class="inline-flex justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg shadow-emerald-900/15 transition hover:bg-emerald-50">
                    Edit Rencana Panen
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
                <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    @if ($harvestPlan->foto)
                        <img src="{{ $harvestPlan->foto_url }}" alt="{{ $harvestPlan->komoditas }}" class="h-80 w-full object-cover">
                    @else
                        <div class="grid h-80 w-full place-items-center bg-emerald-50 text-6xl dark:bg-emerald-50">🌾</div>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Luas Lahan</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">{{ number_format($harvestPlan->luas_lahan_m2, 0, ',', '.') }} m²</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Estimasi Volume</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">{{ number_format($harvestPlan->estimasi_volume_kg, 0, ',', '.') }} Kg</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Estimasi Tanggal Panen</p>
                            <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $harvestPlan->estimasi_tanggal_panen->format('d M Y') }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Status</p>
                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $harvestPlan->statusBadgeClasses() }}">
                                {{ $harvestPlan->statusLabel() }}
                            </span>
                        </div>
                        @if ($harvestPlan->volume_aktual_kg !== null)
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50 sm:col-span-2">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Volume Aktual Hasil Panen</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ number_format($harvestPlan->volume_aktual_kg, 0, ',', '.') }} Kg</p>
                            </div>
                        @endif
                        @if ($harvestPlan->gapoktan)
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50 sm:col-span-2">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Gapoktan Terkait</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $harvestPlan->gapoktan->nama_gapoktan }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h2 class="font-bold text-slate-950 dark:text-slate-950">Catatan</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-600">{{ $harvestPlan->catatan ?: 'Tidak ada catatan.' }}</p>
                    </div>

                    <div class="mt-6 border-t border-emerald-100 pt-5 text-sm text-slate-500 dark:border-emerald-100 dark:text-slate-500">
                        Dibuat pada {{ $harvestPlan->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
