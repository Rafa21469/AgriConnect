<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
            <div class="mb-6 flex flex-col gap-4 border-b border-slate-100 pb-5 dark:border-zinc-800 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <a href="{{ route('petani.products.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Produk</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">{{ $product->nama_produk }}</h1>
                </div>
                <a href="{{ route('petani.products.edit', $product) }}" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                    Edit Produk
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[360px_1fr]">
                <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                    @if ($product->gambar)
                        <x-image-preview :src="$product->gambar_url" :alt="$product->nama_produk" class="h-80 w-full" />
                    @else
                        <div class="grid h-80 w-full place-items-center bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-20 [&>svg]:w-20"><x-app-icon name="leafy-green.svg" /></div>
                    @endif
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Harga</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Stok</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-400">{{ $product->stok }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Metode Penjualan</p>
                            <p class="mt-1 font-bold text-slate-950 dark:text-zinc-50">{{ $product->salesChannelLabel() }}</p>
                            @if ($product->gapoktan)
                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $product->gapoktan->nama_gapoktan }}</p>
                            @endif
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Status Marketplace</p>
                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $product->statusBadgeClasses() }}">
                                {{ $product->statusLabel() }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h2 class="font-bold text-slate-950 dark:text-zinc-50">Deskripsi</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-zinc-400">{{ $product->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="mt-6 border-t border-emerald-100 pt-5 text-sm text-slate-500 dark:border-zinc-800 dark:text-zinc-400">
                        Dibuat pada {{ $product->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
