<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
                <div class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('petani.gapoktan.index') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Gapoktan</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Produk Gapoktan</h1>
                    <p class="mt-2 text-sm text-emerald-50">Kelola produk petani yang diserahkan ke Gapoktan yang Anda pimpin.</p>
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
                            x
                        </button>
                    </div>
                @endif

                <div class="mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-emerald-100 dark:divide-emerald-100">
                            <thead class="bg-emerald-50 dark:bg-emerald-50">
                                <tr>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Produk</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Petani</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Gapoktan</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Harga</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800 dark:text-emerald-800">Status</th>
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
                                                    <p class="text-sm text-slate-500 dark:text-slate-500">Stok {{ $product->stok }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-sm font-bold text-slate-800 dark:text-slate-800">{{ $product->user?->name }}</td>
                                        <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-600">{{ $product->gapoktan?->nama_gapoktan }}</td>
                                        <td class="px-5 py-4 font-bold text-slate-800 dark:text-slate-800">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $product->statusBadgeClasses() }}">
                                                {{ $product->statusLabel() }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <div class="flex justify-end gap-2">
                                                @if ($product->status === \App\Models\Product::STATUS_PENDING_GAPOKTAN)
                                                    <form method="POST" action="{{ route('petani.gapoktan-products.publish', $product) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Terbitkan</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('petani.gapoktan-products.reject', $product) }}" onsubmit="return confirm('Tolak produk ini?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-red-500">Tolak</button>
                                                    </form>
                                                @else
                                                    <span class="text-sm font-semibold text-slate-500 dark:text-slate-500">Sudah diproses</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-14 text-center">
                                            <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🌱</div>
                                            <p class="mt-4 font-bold text-slate-950 dark:text-slate-950">Belum ada produk Gapoktan</p>
                                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Produk yang diserahkan petani ke Gapoktan akan muncul di sini.</p>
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
