@csrf
@php
    $gapoktans = $gapoktans ?? collect();
    $selectedSalesChannel = old('sales_channel', $product->sales_channel ?? \App\Models\Product::SALES_CHANNEL_MANDIRI);
    $selectedGapoktanId = old('gapoktan_id', $product->gapoktan_id ?? '');
    $selectedKategori = old('kategori', $product->kategori ?? '');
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
        <label for="harga" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Harga</label>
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
            <option value="{{ \App\Models\Product::SALES_CHANNEL_GAPOKTAN }}" @selected($selectedSalesChannel === \App\Models\Product::SALES_CHANNEL_GAPOKTAN)>Serahkan ke Gapoktan - menunggu pengelolaan Gapoktan</option>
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
                <option value="{{ $gapoktan->id }}" @selected((string) $selectedGapoktanId === (string) $gapoktan->id)>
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
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="5"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100"
            placeholder="Jelaskan kualitas, ukuran, asal panen, atau catatan pengiriman."
        >{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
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
