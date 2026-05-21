@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="nama_produk" class="text-sm font-bold text-slate-700 dark:text-slate-700">Nama Produk</label>
        <input
            id="nama_produk"
            name="nama_produk"
            type="text"
            value="{{ old('nama_produk', $product->nama_produk ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="Contoh: Beras organik premium"
            required
        >
        @error('nama_produk')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="harga" class="text-sm font-bold text-slate-700 dark:text-slate-700">Harga</label>
        <input
            id="harga"
            name="harga"
            type="number"
            min="0"
            step="0.01"
            value="{{ old('harga', $product->harga ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="15000"
            required
        >
        @error('harga')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stok" class="text-sm font-bold text-slate-700 dark:text-slate-700">Stok</label>
        <input
            id="stok"
            name="stok"
            type="number"
            min="0"
            step="1"
            value="{{ old('stok', $product->stok ?? '') }}"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="100"
            required
        >
        @error('stok')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="text-sm font-bold text-slate-700 dark:text-slate-700">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="5"
            class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900"
            placeholder="Jelaskan kualitas, ukuran, asal panen, atau catatan pengiriman."
        >{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="gambar" class="text-sm font-bold text-slate-700 dark:text-slate-700">Gambar Produk</label>
        <input
            id="gambar"
            name="gambar"
            type="file"
            accept="image/*"
            class="mt-2 w-full rounded-xl border border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-emerald-700 hover:file:bg-emerald-100 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:file:bg-emerald-50 dark:file:text-emerald-700"
        >
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Opsional. Format harus gambar, maksimal 2MB.</p>
        @error('gambar')
            <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
        @enderror

        @isset($product)
            @if ($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="mt-4 h-28 w-28 rounded-2xl object-cover shadow-md">
            @endif
        @endisset
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('petani.products.index') }}" class="inline-flex justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">
        Batal
    </a>
    <button type="submit" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
        {{ $submitLabel }}
    </button>
</div>
