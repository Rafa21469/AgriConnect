<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
            <div class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-emerald-600">Produk Petani</p>
                        <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-zinc-100">Kelola Produk</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk yang tampil di sini hanya milik akun petani yang sedang login.</p>
                    </div>
                    <a href="{{ route('petani.products.create') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                        + Tambah Produk
                    </a>
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('petani.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
                    Beranda
                </a>
                <a href="{{ route('petani.products.create') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                    Tambah Produk
                </a>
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
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Produk</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Harga</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Stok</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Penjualan</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Dibuat</th>
                                <th class="px-5 py-4 text-right text-xs font-bold uppercase text-emerald-800 dark:text-emerald-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-100 dark:divide-zinc-800">
                            @forelse ($products as $product)
                                <tr class="transition hover:bg-emerald-50/60 dark:hover:bg-emerald-50/60">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($product->gambar)
                                                <x-image-preview :src="$product->gambar_url" :alt="$product->nama_produk" class="h-14 w-14 rounded-xl" />
                                            @else
                                                <div class="grid h-14 w-14 place-items-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="leafy-green.svg" /></div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $product->nama_produk }}</p>
                                                <p class="line-clamp-1 text-sm text-slate-500 dark:text-zinc-400">{{ $product->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-slate-800 dark:text-zinc-200">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">{{ $product->stok }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="space-y-2">
                                            <p class="text-sm font-bold text-slate-800 dark:text-zinc-200">{{ $product->salesChannelLabel() }}</p>
                                            @if ($product->gapoktan)
                                                <p class="text-xs text-slate-500 dark:text-zinc-400">{{ $product->gapoktan->nama_gapoktan }}</p>
                                            @endif
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $product->statusBadgeClasses() }}">
                                                {{ $product->statusLabel() }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-500 dark:text-zinc-400">{{ $product->created_at->format('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('petani.products.show', $product) }}" class="rounded-lg border border-emerald-200 px-3 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">Detail</a>
                                            <a href="{{ route('petani.products.edit', $product) }}" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Edit</a>
                                            <form method="POST" action="{{ route('petani.products.destroy', $product) }}" data-confirm="Produk ini akan dihapus permanen dari katalog Anda." data-confirm-title="Hapus produk?" data-confirm-ok="Ya, hapus">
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
                                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 [&>svg]:h-8 [&>svg]:w-8"><x-app-icon name="leafy-green.svg" /></div>
                                        <p class="mt-4 font-bold text-slate-950 dark:text-zinc-50">Belum ada produk</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Tambahkan produk panen pertama Anda untuk mulai berjualan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
