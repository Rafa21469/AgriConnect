<x-app-layout>
    <div class="min-h-screen bg-white px-4 py-8 text-slate-900 dark:bg-white dark:text-slate-900 sm:px-6 lg:px-8">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 lg:flex-row">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
            <div class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                <a href="{{ route('petani.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-bold text-emerald-50">Produk Petani</p>
                        <h1 class="mt-1 text-3xl font-bold text-white">Kelola Produk</h1>
                        <p class="mt-2 text-sm text-emerald-50">Produk yang tampil di sini hanya milik akun petani yang sedang login.</p>
                    </div>
                    <a href="{{ route('petani.products.create') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-emerald-700 shadow-lg shadow-emerald-900/15 transition hover:bg-emerald-50">
                        + Tambah Produk
                    </a>
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('petani.dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">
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
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Produk</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Harga</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Stok</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Penjualan</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Dibuat</th>
                                <th class="px-5 py-4 text-right text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-100 dark:divide-emerald-100">
                            @forelse ($products as $product)
                                <tr class="transition hover:bg-emerald-50/60 dark:hover:bg-emerald-50/60">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            @if ($product->gambar)
                                                <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-14 w-14 rounded-xl object-cover">
                                            @else
                                                <div class="grid h-14 w-14 place-items-center rounded-xl bg-emerald-50 text-2xl dark:bg-emerald-50">🥬</div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="truncate font-bold text-slate-950 dark:text-slate-950">{{ $product->nama_produk }}</p>
                                                <p class="line-clamp-1 text-sm text-slate-500 dark:text-slate-500">{{ $product->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-slate-800 dark:text-slate-800">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-700 dark:bg-emerald-50 dark:text-emerald-700">{{ $product->stok }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="space-y-2">
                                            <p class="text-sm font-bold text-slate-800 dark:text-slate-800">{{ $product->salesChannelLabel() }}</p>
                                            @if ($product->gapoktan)
                                                <p class="text-xs text-slate-500 dark:text-slate-500">{{ $product->gapoktan->nama_gapoktan }}</p>
                                            @endif
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $product->statusBadgeClasses() }}">
                                                {{ $product->statusLabel() }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-500 dark:text-slate-500">{{ $product->created_at->format('d M Y') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('petani.products.show', $product) }}" class="rounded-lg border border-emerald-200 px-3 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">Detail</a>
                                            <a href="{{ route('petani.products.edit', $product) }}" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Edit</a>
                                            <form method="POST" action="{{ route('petani.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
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
                                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🌱</div>
                                        <p class="mt-4 font-bold text-slate-950 dark:text-slate-950">Belum ada produk</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Tambahkan produk panen pertama Anda untuk mulai berjualan.</p>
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
