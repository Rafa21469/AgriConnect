<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
            <div class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                <a href="{{ route('petani.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-bold text-emerald-50">Rencana Panen</p>
                        <h1 class="mt-1 text-3xl font-bold text-white">Kelola Rencana Panen</h1>
                        <p class="mt-2 text-sm text-emerald-50">Daftarkan estimasi hasil panen agar bisa dipasarkan lebih awal.</p>
                    </div>
                    <a href="{{ route('petani.harvest-plans.create') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg shadow-emerald-900/15 transition hover:bg-emerald-50">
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
                    class="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800 dark:border-emerald-200 dark:bg-emerald-50 dark:text-emerald-800"
                >
                    {{ session('success') }}
                    <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100 dark:text-emerald-700 dark:hover:bg-emerald-100">
                        ✕
                    </button>
                </div>
            @endif

            <div class="mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-emerald-100 dark:divide-emerald-100">
                        <thead class="bg-emerald-50 dark:bg-emerald-50">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Komoditas</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Luas Lahan</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Estimasi Panen</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Volume</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Status</th>
                                <th class="px-5 py-4 text-right text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-100 dark:divide-emerald-100">
                            @forelse ($harvestPlans as $harvestPlan)
                                <tr class="transition hover:bg-emerald-50/60 dark:hover:bg-emerald-50/60">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($harvestPlan->foto)
                                                <img src="{{ $harvestPlan->foto_url }}" alt="{{ $harvestPlan->komoditas }}" class="h-14 w-14 rounded-xl object-cover">
                                            @else
                                                <div class="grid h-14 w-14 place-items-center rounded-xl bg-emerald-50 text-2xl dark:bg-emerald-50">🌾</div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-slate-950 dark:text-slate-950">{{ $harvestPlan->komoditas }}</p>
                                                @if ($harvestPlan->gapoktan)
                                                    <p class="line-clamp-1 text-sm text-slate-500 dark:text-slate-500">{{ $harvestPlan->gapoktan->nama_gapoktan }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-slate-800 dark:text-slate-800">{{ number_format($harvestPlan->luas_lahan_m2, 0, ',', '.') }} m²</td>
                                    <td class="px-5 py-4 text-sm text-slate-700 dark:text-slate-700">{{ $harvestPlan->estimasi_tanggal_panen->format('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-700 dark:bg-emerald-50 dark:text-emerald-700">
                                            {{ number_format($harvestPlan->volume_aktual_kg ?? $harvestPlan->estimasi_volume_kg, 0, ',', '.') }} Kg
                                        </span>
                                        @if ($harvestPlan->volume_aktual_kg === null)
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-500">Estimasi</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $harvestPlan->statusBadgeClasses() }}">
                                            {{ $harvestPlan->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap justify-end gap-2">
                                            <a href="{{ route('petani.harvest-plans.show', $harvestPlan) }}" class="rounded-lg border border-emerald-200 px-3 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">Detail</a>
                                            <a href="{{ route('petani.harvest-plans.edit', $harvestPlan) }}" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Edit</a>
                                            @if ($harvestPlan->status === \App\Models\HarvestPlan::STATUS_RENCANA)
                                                <form method="POST" action="{{ route('petani.harvest-plans.mark-harvested', $harvestPlan) }}" class="flex items-center gap-2" onsubmit="return validateMarkHarvested(this)">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="volume_aktual_kg" min="0" step="0.01" placeholder="Volume (Kg)" required class="w-32 rounded-lg border-emerald-100 px-2 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                                    <button type="submit" class="rounded-lg bg-amber-500 px-3 py-2 text-sm font-bold text-white transition hover:bg-amber-400">Tandai Panen</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('petani.harvest-plans.destroy', $harvestPlan) }}" onsubmit="return confirm('Hapus rencana panen ini?')">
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
                                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🌾</div>
                                        <p class="mt-4 font-bold text-slate-950 dark:text-slate-950">Belum ada rencana panen</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Tambahkan rencana panen pertama Anda agar bisa dipasarkan lebih awal.</p>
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
            </main>
        </div>
    </div>

    <script>
        function validateMarkHarvested(form) {
            const input = form.querySelector('input[name="volume_aktual_kg"]');
            if (!input.value || Number(input.value) < 0) {
                alert('Masukkan volume panen aktual yang valid.');
                return false;
            }
            return confirm('Tandai rencana ini sebagai sudah dipanen?');
        }
    </script>
</x-app-layout>
