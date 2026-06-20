<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Keranjang</h1>
                    <p class="mt-2 text-sm text-emerald-50">Produk yang ingin dibeli tampil di halaman ini.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100">✕</button>
                    </div>
                @endif

                @if ($items->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🛒</div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-slate-950">Keranjang masih kosong</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Belum ada produk yang ditambahkan ke keranjang.</p>
                        <a href="{{ route('customer.products.index') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Lihat Produk
                        </a>
                    </section>
                @else
                    <section class="mt-6 space-y-4">
                        @foreach ($items as $item)
                            @php $product = $item['product']; @endphp
                            <article class="flex flex-col gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 sm:flex-row sm:items-center dark:border-emerald-100 dark:bg-white">
                                <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-emerald-50">
                                    @if ($product->gambar)
                                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full w-full place-items-center text-3xl">🥬</div>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-lg font-bold text-slate-950 dark:text-slate-950">{{ $product->nama_produk }}</p>
                                    <p class="text-sm text-slate-500 dark:text-slate-500">Rp {{ number_format($product->harga, 0, ',', '.') }} · {{ $item['quantity'] }} item</p>
                                    <p class="mt-1 text-sm font-bold text-emerald-700">Subtotal: Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                                </div>

                                <div class="flex shrink-0 gap-2">
                                    <a href="{{ route('customer.products.checkout', ['product' => $product, 'jumlah' => $item['quantity']]) }}" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Checkout</a>
                                    <form method="POST" action="{{ route('customer.cart.remove', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-bold text-red-600 transition hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <section class="mt-6 flex flex-col items-stretch justify-between gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 sm:flex-row sm:items-center dark:border-emerald-100 dark:bg-white">
                        <div>
                            <p class="text-sm text-slate-500">Total ({{ $items->count() }} produk)</p>
                            <p class="text-2xl font-bold text-emerald-700">Rp {{ number_format($total, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('customer.products.index') }}" class="rounded-xl border border-emerald-200 px-5 py-3 text-center text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Lanjut Belanja</a>
                    </section>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
