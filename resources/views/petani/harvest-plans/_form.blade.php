@csrf
@php
    $gapoktans = $gapoktans ?? collect();
    $selectedGapoktanId = old('gapoktan_id', $harvestPlan->gapoktan_id ?? '');
    $estimasiTanggalPanen = old('estimasi_tanggal_panen', isset($harvestPlan) ? $harvestPlan->estimasi_tanggal_panen->format('Y-m-d') : '');
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="komoditas" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Jenis Komoditas</label>
        <input
            id="komoditas"
            name="komoditas"
            type="text"
            value="{{ old('komoditas', $harvestPlan->komoditas ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="Contoh: Cabai Rawit Merah"
            required
        >
        @error('komoditas')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="luas_lahan_m2" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Luas Lahan (m²)</label>
        <input
            id="luas_lahan_m2"
            name="luas_lahan_m2"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('luas_lahan_m2', $harvestPlan->luas_lahan_m2 ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="500"
            required
        >
        @error('luas_lahan_m2')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="estimasi_volume_kg" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Estimasi Volume Awal (Kg)</label>
        <input
            id="estimasi_volume_kg"
            name="estimasi_volume_kg"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('estimasi_volume_kg', $harvestPlan->estimasi_volume_kg ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="200"
            required
        >
        @error('estimasi_volume_kg')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
        <div id="estimasi-ai-badge" class="mt-2 hidden rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700"></div>
    </div>

    <div class="md:col-span-2">
        <button
            type="button"
            id="estimate-income-btn"
            data-url="{{ route('petani.harvest-plans.estimate-income') }}"
            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-emerald-200 dark:bg-emerald-50"
        >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M10.75 10.818v2.614A3.13 3.13 0 0 0 11.888 13c.482-.315.612-.648.612-.875 0-.227-.13-.56-.612-.875a3.13 3.13 0 0 0-1.138-.432ZM8.5 8.062c.169-.121.357-.225.562-.31a3.13 3.13 0 0 1 .688-.19v2.614c-.276-.072-.526-.165-.75-.276C8.13 9.595 8 9.262 8 9.035c0-.227.13-.56.5-.973Z" /><path fill-rule="evenodd" d="M10 1c-4.97 0-9 4.03-9 9s4.03 9 9 9 9-4.03 9-9-4.03-9-9-9Zm.75 4.5a.75.75 0 0 0-1.5 0v.519a4.557 4.557 0 0 0-1.328.371c-.61.282-1.153.708-1.46 1.31a2.532 2.532 0 0 0 0 2.346c.307.602.85 1.028 1.46 1.31.418.193.873.328 1.328.371v2.713a3.13 3.13 0 0 1-1.138-.432c-.482-.315-.612-.648-.612-.875a.75.75 0 0 0-1.5 0c0 .968.59 1.733 1.29 2.192.418.274.91.46 1.46.566V14.5a.75.75 0 0 0 1.5 0v-.493a4.557 4.557 0 0 0 1.328-.371c.61-.282 1.153-.708 1.46-1.31a2.532 2.532 0 0 0 0-2.346c-.307-.602-.85-1.028-1.46-1.31a4.557 4.557 0 0 0-1.328-.371V5.5Z" clip-rule="evenodd" /></svg>
            <span data-label>Estimasi Pendapatan Panen</span>
        </button>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Isi komoditas &amp; estimasi volume dulu, lalu lihat perkiraan pendapatan dari harga pasar di platform.</p>

        <div id="income-result" class="mt-3 hidden rounded-xl border border-emerald-100 bg-emerald-50/60 p-4 dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between gap-2">
                <p class="text-sm font-bold text-emerald-800 dark:text-emerald-400">Estimasi Pendapatan Panen</p>
                <span id="income-confidence" class="rounded-full px-2 py-0.5 text-[11px] font-bold"></span>
            </div>
            <p id="income-range" class="mt-1 text-xl font-extrabold text-slate-900 dark:text-zinc-100"></p>
            <p id="income-basis" class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400"></p>
            <p id="income-narrative" class="mt-2 hidden rounded-lg bg-white/70 p-2 text-xs leading-relaxed text-slate-700 dark:bg-zinc-800/70 dark:text-zinc-300"></p>
        </div>
        <p id="income-error" class="mt-2 hidden text-sm font-semibold text-amber-700"></p>
    </div>

    <div class="md:col-span-2">
        <label for="estimasi_tanggal_panen" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Estimasi Tanggal Panen</label>
        <input
            id="estimasi_tanggal_panen"
            name="estimasi_tanggal_panen"
            type="date"
            value="{{ $estimasiTanggalPanen }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            required
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Tanggal panen tidak boleh di masa lalu.</p>
        @error('estimasi_tanggal_panen')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="gapoktan_id" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Gapoktan Terkait</label>
        <select
            id="gapoktan_id"
            name="gapoktan_id"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
        >
            <option value="">Tidak terkait Gapoktan</option>
            @foreach ($gapoktans as $gapoktan)
                <option value="{{ $gapoktan->id }}" @selected((string) $selectedGapoktanId === (string) $gapoktan->id)>
                    {{ $gapoktan->nama_gapoktan }}
                </option>
            @endforeach
        </select>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Opsional. Pilih Gapoktan agar rencana panen ini ikut dikonsolidasikan kelompok.</p>
        @error('gapoktan_id')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="catatan" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Catatan</label>
        <textarea
            id="catatan"
            name="catatan"
            rows="4"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="Catatan tambahan, misalnya kondisi lahan atau risiko cuaca."
        >{{ old('catatan', $harvestPlan->catatan ?? '') }}</textarea>
        @error('catatan')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="foto" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Foto Kondisi Lahan/Bibit</label>
        <input
            id="foto"
            name="foto"
            type="file"
            accept="image/*"
            class="mt-2 w-full rounded-xl border border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-emerald-700 hover:file:bg-emerald-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100 dark:file:bg-emerald-50 dark:file:text-emerald-700"
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Opsional. Format harus gambar, maksimal 2MB.</p>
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
    <a href="{{ route('petani.harvest-plans.index') }}" class="inline-flex justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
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

    (function () {
        const btn = document.getElementById('estimate-income-btn');
        if (! btn) {
            return;
        }

        const label = btn.querySelector('[data-label]');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const komoditasInput = document.getElementById('komoditas');
        const volumeInput = document.getElementById('estimasi_volume_kg');
        const result = document.getElementById('income-result');
        const rangeEl = document.getElementById('income-range');
        const basisEl = document.getElementById('income-basis');
        const confidenceEl = document.getElementById('income-confidence');
        const narrativeEl = document.getElementById('income-narrative');
        const errorBox = document.getElementById('income-error');

        const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

        const confidenceStyles = {
            tinggi: { text: 'Keyakinan tinggi', class: 'bg-emerald-100 text-emerald-800' },
            sedang: { text: 'Keyakinan sedang', class: 'bg-amber-100 text-amber-800' },
            rendah: { text: 'Keyakinan rendah', class: 'bg-slate-200 text-slate-700' },
        };

        btn.addEventListener('click', async function () {
            const komoditas = komoditasInput?.value.trim() ?? '';
            const volume = parseFloat(volumeInput?.value);

            errorBox.classList.add('hidden');
            errorBox.textContent = '';

            if (komoditas === '' || ! volume || volume <= 0) {
                errorBox.textContent = 'Isi Jenis Komoditas dan Estimasi Volume terlebih dahulu.';
                errorBox.classList.remove('hidden');
                return;
            }

            const originalLabel = label.textContent;
            btn.disabled = true;
            label.textContent = 'Menghitung...';

            try {
                const response = await fetch(btn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({
                        komoditas: komoditas,
                        estimasi_volume_kg: volume,
                    }),
                });

                const data = await response.json();

                if (! response.ok) {
                    throw new Error(data.message || 'Gagal menghitung estimasi pendapatan.');
                }

                if (! data.available) {
                    result.classList.add('hidden');
                    errorBox.textContent = data.message || 'Data pasar belum cukup untuk estimasi.';
                    errorBox.classList.remove('hidden');
                    return;
                }

                rangeEl.textContent = rupiah(data.income.min) + ' – ' + rupiah(data.income.max);
                basisEl.textContent = 'Median ' + rupiah(data.income.median)
                    + ' · harga pasar ' + rupiah(data.per_kg.min) + '–' + rupiah(data.per_kg.max) + '/kg'
                    + ' · dari ' + data.sample_size + (data.basis === 'transaksi' ? ' transaksi terbayar' : ' listing aktif');

                const conf = confidenceStyles[data.confidence] || confidenceStyles.sedang;
                confidenceEl.textContent = conf.text;
                confidenceEl.className = 'rounded-full px-2 py-0.5 text-[11px] font-bold ' + conf.class;

                if (data.narrative) {
                    narrativeEl.textContent = '💡 ' + data.narrative;
                    narrativeEl.classList.remove('hidden');
                } else {
                    narrativeEl.classList.add('hidden');
                }

                result.classList.remove('hidden');
            } catch (error) {
                result.classList.add('hidden');
                errorBox.textContent = error.message || 'Terjadi kesalahan saat menghitung estimasi pendapatan.';
                errorBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                label.textContent = originalLabel;
            }
        });
    })();
</script>
