<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">
            <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('petani.products.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-600 dark:text-emerald-300">← Kembali ke Produk</a>
                    <h1 class="mt-3 text-3xl font-bold text-slate-950 dark:text-white">{{ $product->nama_produk }}</h1>
                </div>
                <a href="{{ route('petani.products.edit', $product) }}" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                    Edit Produk
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
                <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/5 dark:border-slate-800 dark:bg-slate-900">
                    @if ($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-80 w-full object-cover">
                    @else
                        <div class="grid h-80 w-full place-items-center bg-emerald-50 text-6xl dark:bg-emerald-950/30">🥬</div>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/5 dark:border-slate-800 dark:bg-slate-900">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-950/30">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Harga</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-300">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-950/30">
                            <p class="text-sm text-slate-500 dark:text-slate-400">Stok</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-300">{{ $product->stok }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h2 class="font-bold text-slate-950 dark:text-white">Deskripsi</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $product->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-5 text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
                        Dibuat pada {{ $product->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
