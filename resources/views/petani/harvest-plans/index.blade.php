<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5" x-data="{ markOpen: false, markAction: null }">
            <div class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-emerald-600">Rencana Panen</p>
                        <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-zinc-100">Kelola Rencana Panen</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Daftarkan estimasi hasil panen agar bisa dipasarkan lebih awal.</p>
                    </div>
                    <a href="{{ route('petani.harvest-plans.create') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                        + Tambah Rencana Panen
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div
                    x-data="{ show: true }"
                    x-init="setTimeout(() => show = false, 3000)"
                    x-show="show"
                    x-transition.opacity.duration.300ms
                    class="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800 dark:border-zinc-700 dark:bg-emerald-500/10 dark:text-emerald-300"
                >
                    {{ session('success') }}
                    <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100 dark:text-emerald-400 dark:hover:bg-emerald-100">
                        <x-app-icon name="x.svg" class="[&>svg]:h-4 [&>svg]:w-4" />
                    </button>
                </div>
            @endif

            <div class="mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-emerald-100 dark:divide-zinc-800">
                        <thead class="bg-emerald-50 dark:bg-emerald-500/10">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Komoditas</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Luas Lahan</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Estimasi Panen</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Volume</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Status</th>
                                <th class="px-5 py-4 text-right text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-100 dark:divide-zinc-800">
                            @forelse ($harvestPlans as $harvestPlan)
                                <tr class="transition hover:bg-emerald-50/60 dark:hover:bg-emerald-50/60">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($harvestPlan->foto)
                                                <x-image-preview :src="$harvestPlan->foto_url" :alt="$harvestPlan->komoditas" class="h-14 w-14 rounded-xl" />
                                            @else
                                                <div class="grid h-14 w-14 place-items-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="wheat.svg" /></div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $harvestPlan->komoditas }}</p>
                                                @if ($harvestPlan->gapoktan)
                                                    <p class="line-clamp-1 text-sm text-slate-500 dark:text-zinc-400">{{ $harvestPlan->gapoktan->nama_gapoktan }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-slate-800 dark:text-zinc-200">{{ number_format($harvestPlan->luas_lahan_m2, 0, ',', '.') }} m²</td>
                                    <td class="px-5 py-4 text-sm text-slate-700 dark:text-zinc-300">{{ $harvestPlan->estimasi_tanggal_panen->format('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                                            {{ number_format($harvestPlan->volume_aktual_kg ?? $harvestPlan->estimasi_volume_kg, 0, ',', '.') }} Kg
                                        </span>
                                        @if ($harvestPlan->volume_aktual_kg === null)
                                            <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Estimasi</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $harvestPlan->statusBadgeClasses() }}">
                                            {{ $harvestPlan->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('petani.harvest-plans.show', $harvestPlan) }}" class="rounded-lg border border-emerald-200 px-3 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">Detail</a>
                                            <a href="{{ route('petani.harvest-plans.edit', $harvestPlan) }}" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Edit</a>
                                            @if ($harvestPlan->status === \App\Models\HarvestPlan::STATUS_RENCANA)
                                                <button type="button"
                                                        @click="markAction = '{{ route('petani.harvest-plans.mark-harvested', $harvestPlan) }}'; markOpen = true"
                                                        class="rounded-lg bg-amber-500 px-3 py-2 text-sm font-bold text-white transition hover:bg-amber-400">Tandai Panen</button>
                                            @endif
                                            <form method="POST" action="{{ route('petani.harvest-plans.destroy', $harvestPlan) }}" data-confirm="Rencana panen ini akan dihapus permanen dan tidak dapat dikembalikan." data-confirm-title="Hapus rencana panen?" data-confirm-ok="Ya, hapus">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-red-500">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-8 [&>svg]:w-8"><x-app-icon name="wheat.svg" /></div>
                                        <p class="mt-4 font-bold text-slate-950 dark:text-zinc-50">Belum ada rencana panen</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Tambahkan rencana panen pertama Anda agar bisa dipasarkan lebih awal.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $harvestPlans->links() }}
            </div>

            {{-- Modal: Tandai Hasil Panen --}}
            <div x-show="markOpen" x-cloak x-transition.opacity
                 @keydown.escape.window="markOpen = false"
                 @click.self="markOpen = false"
                 class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" style="display: none;">
                <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl dark:bg-zinc-900"
                     x-show="markOpen" x-transition>
                    <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="wheat.svg" /></div>
                    <h3 class="mt-4 text-center text-lg font-bold text-slate-950 dark:text-zinc-50">Tandai Hasil Panen</h3>
                    <p class="mt-1 text-center text-sm text-slate-500 dark:text-zinc-400">Masukkan volume panen yang benar-benar diperoleh.</p>

                    <form method="POST" :action="markAction" class="mt-5">
                        @csrf
                        @method('PATCH')
                        <label for="modal_volume_aktual_kg" class="text-sm font-semibold text-slate-700 dark:text-zinc-300">Volume aktual (Kg)</label>
                        <input id="modal_volume_aktual_kg" type="number" name="volume_aktual_kg" min="0" step="0.01" required
                               placeholder="Contoh: 120"
                               class="mt-1 w-full rounded-lg border-emerald-100 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">

                        <div class="mt-6 flex gap-3">
                            <button type="button" @click="markOpen = false"
                                    class="flex-1 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-300">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                Konfirmasi Panen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
