@csrf
@php
    $gapoktans = $gapoktans ?? collect();
    $ketuaGapoktanIds = $ketuaGapoktanIds ?? [];
    $selectedSalesChannel = old('sales_channel', $product->sales_channel ?? \App\Models\Product::SALES_CHANNEL_MANDIRI);
    $selectedGapoktanId = old('gapoktan_id', $product->gapoktan_id ?? '');
    $selectedKategori = old('kategori', $product->kategori ?? '');
    $komisiPersen = \App\Models\PlatformSetting::gapoktanKomisiPersen();
    $komisiPersenLabel = rtrim(rtrim(number_format($komisiPersen, 2, ',', '.'), '0'), ',');
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="nama_produk" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Nama Produk</label>
        <input
            id="nama_produk"
            name="nama_produk"
            type="text"
            value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="Contoh: Beras organik premium"
            required
        >
        @error('nama_produk')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="harga" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Harga</label>
            <button
                type="button"
                id="predict-price-btn"
                data-url="{{ route('petani.products.predict-price') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-emerald-200 dark:bg-emerald-50"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M1 2.75A.75.75 0 0 1 1.75 2h16.5a.75.75 0 0 1 0 1.5H18v8.75A2.75 2.75 0 0 1 15.25 15h-1.072l.798 3.06a.75.75 0 0 1-1.452.38L13.41 18H6.59l-.114.44a.75.75 0 0 1-1.452-.38L5.823 15H4.75A2.75 2.75 0 0 1 2 12.25V3.5h-.25A.75.75 0 0 1 1 2.75ZM7.373 15l-.391 1.5h6.037l-.392-1.5H7.373Zm7.49-8.931a.75.75 0 0 1-.175 1.046 19.326 19.326 0 0 0-3.398 3.098.75.75 0 0 1-1.097.04L8.5 8.561l-2.22 2.22a.75.75 0 1 1-1.06-1.06l2.75-2.75a.75.75 0 0 1 1.06 0l1.664 1.663a20.786 20.786 0 0 1 3.122-2.74.75.75 0 0 1 1.047.176Z" clip-rule="evenodd" /></svg>
                <span data-label>Harga Rekomendasi</span>
            </button>
        </div>
        <input
            id="harga"
            name="harga"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('harga', $product->harga ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="15000"
            required
        >
        @error('harga')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror

        <div id="predict-price-result" class="mt-3 hidden rounded-xl border border-emerald-100 bg-emerald-50/60 p-3 text-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between gap-2">
                <p class="font-bold text-emerald-800 dark:text-emerald-400">Rekomendasi harga</p>
                <span id="predict-price-confidence" class="rounded-full px-2 py-0.5 text-[11px] font-bold"></span>
            </div>
            <p id="predict-price-range" class="mt-1 text-base font-extrabold text-slate-900 dark:text-zinc-100"></p>
            <p id="predict-price-basis" class="mt-0.5 text-xs text-slate-500 dark:text-zinc-400"></p>
            <p id="predict-price-narrative" class="mt-2 hidden rounded-lg bg-white/70 p-2 text-xs leading-relaxed text-slate-700 dark:bg-zinc-800/70 dark:text-zinc-300"></p>
            <button type="button" id="predict-price-apply" class="mt-2 hidden text-xs font-bold text-emerald-700 underline transition hover:text-emerald-900 dark:text-emerald-400">
                Pakai harga tengah (median)
            </button>
        </div>
        <p id="predict-price-error" class="mt-2 hidden text-sm font-semibold text-amber-700"></p>
    </div>

    <div>
        <label for="stok" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Stok</label>
        <input
            id="stok"
            name="stok"
            type="number"
            min="0"
            step="1"
            value="{{ old('stok', $product->stok ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="100"
            required
        >
        @error('stok')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="berat_gram" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Berat per Item (gram)</label>
        <input
            id="berat_gram"
            name="berat_gram"
            type="number"
            min="1"
            step="1"
            value="{{ old('berat_gram', $product->berat_gram ?? 1000) }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="1000"
            required
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Berat satu item dalam gram (1 kg = 1000 gram). Dipakai untuk menghitung ongkos kirim ke pembeli.</p>
        @error('berat_gram')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="kategori" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Kategori Produk</label>
        <select
            id="kategori"
            name="kategori"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            required
        >
            <option value="" disabled @selected($selectedKategori === '')>Pilih kategori produk</option>
            @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected($selectedKategori === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Pilih kategori yang paling sesuai dengan produk panen Anda.</p>
        @error('kategori')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="sales_channel" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Metode Penjualan</label>
        <select
            id="sales_channel"
            name="sales_channel"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            required
        >
            <option value="{{ \App\Models\Product::SALES_CHANNEL_MANDIRI }}" @selected($selectedSalesChannel === \App\Models\Product::SALES_CHANNEL_MANDIRI)>Jual mandiri - langsung tampil ke marketplace customer</option>
            <option value="{{ \App\Models\Product::SALES_CHANNEL_GAPOKTAN }}" @selected($selectedSalesChannel === \App\Models\Product::SALES_CHANNEL_GAPOKTAN)>Melalui Gapoktan - dikelola bersama kelompok</option>
        </select>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Pilih jual mandiri jika Anda ingin mengelola produk sendiri. Pilih Gapoktan jika produk akan dikelola kelompok.</p>
        @error('sales_channel')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="gapoktan_id" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Gapoktan Tujuan</label>
        <select
            id="gapoktan_id"
            name="gapoktan_id"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
        >
            <option value="">Tidak melalui Gapoktan</option>
            @foreach ($gapoktans as $gapoktan)
                <option value="{{ $gapoktan->id }}" data-ketua="{{ in_array((int) $gapoktan->id, $ketuaGapoktanIds, true) ? '1' : '0' }}" @selected((string) $selectedGapoktanId === (string) $gapoktan->id)>
                    {{ $gapoktan->nama_gapoktan }}
                </option>
            @endforeach
        </select>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Wajib dipilih jika metode penjualan adalah melalui Gapoktan.</p>
        @if ($gapoktans->isEmpty())
            <p class="mt-2 text-sm font-semibold text-amber-700">Anda belum tergabung dalam Gapoktan, jadi produk hanya bisa dijual mandiri.</p>
        @endif
        @error('gapoktan_id')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror

        <div
            id="gapoktan-komisi-notice"
            class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-300/40 dark:bg-amber-950/30 {{ $selectedSalesChannel === \App\Models\Product::SALES_CHANNEL_GAPOKTAN ? '' : 'hidden' }}"
        >
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mt-0.5 h-5 w-5 flex-none text-amber-600 dark:text-amber-400"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" /></svg>
                <div class="text-sm text-amber-800 dark:text-amber-200">
                    <p class="font-bold">Komisi Gapoktan {{ $komisiPersenLabel }}%</p>
                    <p class="mt-1">
                        Dengan menyerahkan produk ke Gapoktan, Anda menyetujui potongan komisi sebesar
                        <span class="font-semibold">{{ $komisiPersenLabel }}%</span> dari subtotal produk pada setiap penjualan yang berhasil.
                        Komisi hanya dipotong setelah pesanan dibayar, tidak dikenakan pada ongkos kirim, dan
                        dibatalkan jika pesanan di-refund. Contoh: dari penjualan Rp100.000 Anda menerima
                        <span class="font-semibold">Rp{{ number_format(100000 - (100000 * $komisiPersen / 100), 0, ',', '.') }}</span>.
                    </p>
                </div>
            </div>
        </div>

        @php
            $selectedIsKetua = $selectedGapoktanId !== '' && in_array((int) $selectedGapoktanId, $ketuaGapoktanIds, true);
            $showStatusNote = $selectedSalesChannel === \App\Models\Product::SALES_CHANNEL_GAPOKTAN && $selectedGapoktanId !== '';
        @endphp
        <p
            id="gapoktan-status-note"
            class="mt-3 text-sm font-semibold {{ $showStatusNote ? '' : 'hidden' }} {{ $selectedIsKetua ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}"
            data-ketua-text="Sebagai ketua, produk ini langsung tampil di marketplace tanpa perlu menunggu persetujuan."
            data-anggota-text="Produk akan menunggu persetujuan ketua Gapoktan sebelum tampil di marketplace."
        >{{ $selectedIsKetua ? 'Sebagai ketua, produk ini langsung tampil di marketplace tanpa perlu menunggu persetujuan.' : 'Produk akan menunggu persetujuan ketua Gapoktan sebelum tampil di marketplace.' }}</p>
    </div>

    <div class="md:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="deskripsi" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Deskripsi</label>
            <button
                type="button"
                id="generate-description-btn"
                data-url="{{ route('petani.products.generate-description') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-60 dark:border-emerald-200 dark:bg-emerald-50"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path d="M11.5 2a.75.75 0 0 1 .7.48l.9 2.34 2.34.9a.75.75 0 0 1 0 1.4l-2.34.9-.9 2.34a.75.75 0 0 1-1.4 0l-.9-2.34-2.34-.9a.75.75 0 0 1 0-1.4l2.34-.9.9-2.34A.75.75 0 0 1 11.5 2ZM5.5 11a.75.75 0 0 1 .7.48l.49 1.28 1.28.49a.75.75 0 0 1 0 1.4l-1.28.49-.49 1.28a.75.75 0 0 1-1.4 0l-.49-1.28-1.28-.49a.75.75 0 0 1 0-1.4l1.28-.49.49-1.28A.75.75 0 0 1 5.5 11Z" /></svg>
                <span data-label>Buat dengan Agrivo AI</span>
            </button>
        </div>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="5"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="Jelaskan kualitas, ukuran, asal panen, atau catatan pengiriman."
        >{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Isi nama produk &amp; kategori dulu, lalu klik <span class="font-semibold">Buat dengan Agrivo AI</span> untuk membuat draf deskripsi otomatis. Anda tetap bisa menyuntingnya.</p>
        <p id="generate-description-error" class="mt-2 hidden text-sm font-semibold text-red-600"></p>
        @error('deskripsi')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="gambar" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Gambar Produk</label>
        <input
            id="gambar"
            name="gambar"
            type="file"
            accept="image/*"
            class="mt-2 w-full rounded-xl border border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-emerald-700 hover:file:bg-emerald-100 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100 dark:file:bg-emerald-50 dark:file:text-emerald-700"
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Opsional. Format harus gambar, maksimal 2MB.</p>
        @error('gambar')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror

        @isset($product)
            @if ($product->gambar)
                <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="mt-4 h-28 w-28 rounded-2xl object-cover shadow-md">
            @endif
        @endisset
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('petani.products.index') }}" class="inline-flex justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
        Batal
    </a>
    <button type="submit" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
        {{ $submitLabel }}
    </button>
</div>

<script>
    (function () {
        const channel = document.getElementById('sales_channel');
        const notice = document.getElementById('gapoktan-komisi-notice');
        if (! channel || ! notice) {
            return;
        }

        const gapoktanValue = @json(\App\Models\Product::SALES_CHANNEL_GAPOKTAN);
        const gapoktanSelect = document.getElementById('gapoktan_id');
        const statusNote = document.getElementById('gapoktan-status-note');

        function syncNotice() {
            const isGapoktan = channel.value === gapoktanValue;
            notice.classList.toggle('hidden', ! isGapoktan);

            if (! statusNote || ! gapoktanSelect) {
                return;
            }

            const selectedOption = gapoktanSelect.options[gapoktanSelect.selectedIndex];
            const hasTarget = isGapoktan && gapoktanSelect.value !== '';
            statusNote.classList.toggle('hidden', ! hasTarget);

            if (! hasTarget) {
                return;
            }

            const isKetua = selectedOption && selectedOption.dataset.ketua === '1';
            statusNote.textContent = isKetua ? statusNote.dataset.ketuaText : statusNote.dataset.anggotaText;
            statusNote.classList.toggle('text-emerald-700', isKetua);
            statusNote.classList.toggle('dark:text-emerald-400', isKetua);
            statusNote.classList.toggle('text-amber-700', ! isKetua);
            statusNote.classList.toggle('dark:text-amber-400', ! isKetua);
        }

        channel.addEventListener('change', syncNotice);
        if (gapoktanSelect) {
            gapoktanSelect.addEventListener('change', syncNotice);
        }
        syncNotice();
    })();
</script>

<script>
    (function () {
        const btn = document.getElementById('generate-description-btn');
        if (! btn) {
            return;
        }

        const label = btn.querySelector('[data-label]');
        const deskripsi = document.getElementById('deskripsi');
        const errorBox = document.getElementById('generate-description-error');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        btn.addEventListener('click', async function () {
            const nama = document.getElementById('nama_produk')?.value.trim() ?? '';

            errorBox.classList.add('hidden');
            errorBox.textContent = '';

            if (nama === '') {
                errorBox.textContent = 'Isi Nama Produk terlebih dahulu sebelum membuat deskripsi.';
                errorBox.classList.remove('hidden');
                return;
            }

            const originalLabel = label.textContent;
            btn.disabled = true;
            label.textContent = 'Membuat...';

            try {
                const response = await fetch(btn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({
                        nama_produk: nama,
                        kategori: document.getElementById('kategori')?.value || null,
                        harga: document.getElementById('harga')?.value || null,
                        catatan: deskripsi.value.trim() || null,
                    }),
                });

                const data = await response.json();

                if (! response.ok) {
                    throw new Error(data.message || 'Gagal membuat deskripsi.');
                }

                deskripsi.value = data.description ?? '';
            } catch (error) {
                errorBox.textContent = error.message || 'Terjadi kesalahan saat membuat deskripsi.';
                errorBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                label.textContent = originalLabel;
            }
        });
    })();
</script>

<script>
    (function () {
        const btn = document.getElementById('predict-price-btn');
        if (! btn) {
            return;
        }

        const label = btn.querySelector('[data-label]');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const harga = document.getElementById('harga');
        const result = document.getElementById('predict-price-result');
        const rangeEl = document.getElementById('predict-price-range');
        const basisEl = document.getElementById('predict-price-basis');
        const confidenceEl = document.getElementById('predict-price-confidence');
        const narrativeEl = document.getElementById('predict-price-narrative');
        const applyBtn = document.getElementById('predict-price-apply');
        const errorBox = document.getElementById('predict-price-error');

        const rupiah = (n) => 'Rp' + Math.round(n).toLocaleString('id-ID');

        const confidenceStyles = {
            tinggi: { text: 'Keyakinan tinggi', class: 'bg-emerald-100 text-emerald-800' },
            sedang: { text: 'Keyakinan sedang', class: 'bg-amber-100 text-amber-800' },
            rendah: { text: 'Keyakinan rendah', class: 'bg-slate-200 text-slate-700' },
        };

        let medianValue = null;

        applyBtn.addEventListener('click', function () {
            if (medianValue !== null) {
                harga.value = Math.round(medianValue);
            }
        });

        btn.addEventListener('click', async function () {
            const kategori = document.getElementById('kategori')?.value || '';

            errorBox.classList.add('hidden');
            errorBox.textContent = '';

            if (kategori === '') {
                errorBox.textContent = 'Pilih Kategori Produk terlebih dahulu untuk melihat rekomendasi harga.';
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
                        kategori: kategori,
                        berat_gram: document.getElementById('berat_gram')?.value || null,
                        harga: harga.value || null,
                    }),
                });

                const data = await response.json();

                if (! response.ok) {
                    throw new Error(data.message || 'Gagal menghitung rekomendasi harga.');
                }

                if (! data.available) {
                    result.classList.add('hidden');
                    errorBox.textContent = data.message || 'Data pasar belum cukup untuk prediksi.';
                    errorBox.classList.remove('hidden');
                    return;
                }

                const perItem = data.per_item;
                const range = perItem ?? data.per_kg;
                const unit = perItem ? '/ item' : '/ kg';
                medianValue = range.median;

                rangeEl.textContent = rupiah(range.min) + ' – ' + rupiah(range.max) + ' ' + unit;
                basisEl.textContent = 'Median ' + rupiah(range.median) + ' ' + unit
                    + ' · dari ' + data.sample_size + (data.basis === 'transaksi' ? ' transaksi terbayar' : ' listing aktif')
                    + ' kategori ' + (data.kategori_label || '');

                const conf = confidenceStyles[data.confidence] || confidenceStyles.sedang;
                confidenceEl.textContent = conf.text;
                confidenceEl.className = 'rounded-full px-2 py-0.5 text-[11px] font-bold ' + conf.class;

                if (data.narrative) {
                    narrativeEl.textContent = data.narrative;
                    narrativeEl.classList.remove('hidden');
                } else {
                    narrativeEl.classList.add('hidden');
                }

                applyBtn.classList.toggle('hidden', perItem === null);
                result.classList.remove('hidden');
            } catch (error) {
                result.classList.add('hidden');
                errorBox.textContent = error.message || 'Terjadi kesalahan saat menghitung rekomendasi harga.';
                errorBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                label.textContent = originalLabel;
            }
        });
    })();
</script>
