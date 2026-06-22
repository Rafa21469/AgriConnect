@csrf
@php
    $gapoktans = $gapoktans ?? collect();
    $selectedGapoktanId = old('gapoktan_id', $harvestPlan->gapoktan_id ?? '');
    $estimasiTanggalPanen = old('estimasi_tanggal_panen', isset($harvestPlan) ? $harvestPlan->estimasi_tanggal_panen->format('Y-m-d') : '');
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="komoditas" class="text-sm font-bold text-slate-700 dark:text-slate-700">Jenis Komoditas</label>
        <input
            id="komoditas"
            name="komoditas"
            type="text"
            value="{{ old('komoditas', $harvestPlan->komoditas ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="Contoh: Cabai Rawit Merah"
            required
        >
        @error('komoditas')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="luas_lahan_m2" class="text-sm font-bold text-slate-700 dark:text-slate-700">Luas Lahan (m²)</label>
        <input
            id="luas_lahan_m2"
            name="luas_lahan_m2"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('luas_lahan_m2', $harvestPlan->luas_lahan_m2 ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="500"
            required
        >
        @error('luas_lahan_m2')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="estimasi_volume_kg" class="text-sm font-bold text-slate-700 dark:text-slate-700">Estimasi Volume Awal (Kg)</label>
        <input
            id="estimasi_volume_kg"
            name="estimasi_volume_kg"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('estimasi_volume_kg', $harvestPlan->estimasi_volume_kg ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="200"
            required
        >
        @error('estimasi_volume_kg')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
        <div id="estimasi-ai-badge" class="mt-2 hidden rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"></div>
    </div>

    <div class="md:col-span-2">
        <label for="estimasi_tanggal_panen" class="text-sm font-bold text-slate-700 dark:text-slate-700">Estimasi Tanggal Panen</label>
        <input
            id="estimasi_tanggal_panen"
            name="estimasi_tanggal_panen"
            type="date"
            value="{{ $estimasiTanggalPanen }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            required
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Tanggal panen tidak boleh di masa lalu.</p>
        @error('estimasi_tanggal_panen')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="gapoktan_id" class="text-sm font-bold text-slate-700 dark:text-slate-700">Gapoktan Terkait</label>
        <select
            id="gapoktan_id"
            name="gapoktan_id"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
        >
            <option value="">Tidak terkait Gapoktan</option>
            @foreach ($gapoktans as $gapoktan)
                <option value="{{ $gapoktan->id }}" @selected((string) $selectedGapoktanId === (string) $gapoktan->id)>
                    {{ $gapoktan->nama_gapoktan }}
                </option>
            @endforeach
        </select>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Opsional. Pilih Gapoktan agar rencana panen ini ikut dikonsolidasikan kelompok.</p>
        @error('gapoktan_id')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="catatan" class="text-sm font-bold text-slate-700 dark:text-slate-700">Catatan</label>
        <textarea
            id="catatan"
            name="catatan"
            rows="4"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="Catatan tambahan, misalnya kondisi lahan atau risiko cuaca."
        >{{ old('catatan', $harvestPlan->catatan ?? '') }}</textarea>
        @error('catatan')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="foto" class="text-sm font-bold text-slate-700 dark:text-slate-700">Foto Kondisi Lahan/Bibit</label>
        <input
            id="foto"
            name="foto"
            type="file"
            accept="image/*"
            class="mt-2 w-full rounded-xl border border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-emerald-700 hover:file:bg-emerald-100 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:file:bg-emerald-50 dark:file:text-emerald-700"
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Opsional. Format harus gambar, maksimal 2MB.</p>
        @error('foto')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror

        @isset($harvestPlan)
            @if ($harvestPlan->foto)
                <img src="{{ $harvestPlan->foto_url }}" alt="{{ $harvestPlan->komoditas }}" class="mt-4 h-28 w-28 rounded-2xl object-cover shadow-md">
            @endif
        @endisset
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('petani.harvest-plans.index') }}" class="inline-flex justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">
        Batal
    </a>
    <button type="submit" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
        {{ $submitLabel }}
    </button>
</div>

<script>
    (function () {
        const komoditasInput = document.getElementById('komoditas');
        const luasInput = document.getElementById('luas_lahan_m2');
        const badge = document.getElementById('estimasi-ai-badge');
        let timer;

        function fetchEstimasi() {
            const komoditas = komoditasInput.value.trim();
            const luas = parseFloat(luasInput.value);

            if (!komoditas || !luas || luas <= 0) {
                badge.classList.add('hidden');
                return;
            }

            const params = new URLSearchParams({ komoditas, luas_lahan_m2: luas });

            fetch(`{{ route('petani.harvest-plans.estimate') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
            })
                .then((res) => res.json())
                .then(({ estimasi }) => {
                    if (!estimasi) {
                        badge.classList.add('hidden');
                        return;
                    }

                    badge.textContent = `Estimasi: ${estimasi.estimasi_volume_kg.toLocaleString('id-ID')} Kg (berdasarkan ${estimasi.jumlah_data} riwayat panen komoditas ini)`;
                    badge.classList.remove('hidden');
                })
                .catch(() => badge.classList.add('hidden'));
        }

        [komoditasInput, luasInput].forEach((el) => {
            el.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(fetchEstimasi, 400);
            });
        });
    })();
</script>
