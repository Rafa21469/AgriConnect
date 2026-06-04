<x-app-layout>
    <div class="min-h-screen bg-white px-4 py-8 text-slate-900 dark:bg-white dark:text-slate-900 sm:px-6 lg:px-8">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 lg:flex-row">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
            <div class="mb-6 flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('petani.products.index') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Produk</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">{{ $product->nama_produk }}</h1>
                </div>
                <a href="{{ route('petani.products.edit', $product) }}" class="inline-flex justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg shadow-emerald-900/15 transition hover:bg-emerald-50">
                    Edit Produk
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
                <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    @if ($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-80 w-full object-cover">
                    @else
                        <div class="grid h-80 w-full place-items-center bg-emerald-50 text-6xl dark:bg-emerald-50">🥬</div>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Harga</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Stok</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">{{ $product->stok }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Metode Penjualan</p>
                            <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $product->salesChannelLabel() }}</p>
                            @if ($product->gapoktan)
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">{{ $product->gapoktan->nama_gapoktan }}</p>
                            @endif
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Status Marketplace</p>
                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $product->statusBadgeClasses() }}">
                                {{ $product->statusLabel() }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h2 class="font-bold text-slate-950 dark:text-slate-950">Deskripsi</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-600">{{ $product->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="mt-6 border-t border-emerald-100 pt-5 text-sm text-slate-500 dark:border-emerald-100 dark:text-slate-500">
                        Dibuat pada {{ $product->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
