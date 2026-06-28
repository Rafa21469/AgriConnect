<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Keranjang</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk yang ingin dibeli tampil di halaman ini.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100"><x-app-icon name="x.svg" class="[&>svg]:h-4 [&>svg]:w-4" /></button>
                    </div>
                @endif

                @if ($items->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10">
                            <span class="h-8 w-8 [&>svg]:h-8 [&>svg]:w-8">{!! file_get_contents(resource_path('icons/shopping-cart.svg')) !!}</span>
                        </div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-zinc-50">Keranjang masih kosong</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Belum ada produk yang ditambahkan ke keranjang.</p>
                        <a href="{{ route('customer.products.index') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Lihat Produk
                        </a>
                    </section>
                @else
                    <section class="mt-6 space-y-4">
                        @foreach ($items as $item)
                            @php $product = $item['product']; @endphp
                            <article class="flex flex-col gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 sm:flex-row sm:items-center dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-emerald-50">
                                    @if ($product->gambar)
                                        <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="h-full w-full object-cover">
                                    @else
                                        <x-product-placeholder icon-class="h-2/5 w-2/5" />
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-lg font-bold text-slate-950 dark:text-zinc-50">{{ $product->nama_produk }}</p>
                                    <p class="text-sm text-slate-500 dark:text-zinc-400">Rp {{ number_format($product->harga, 0, ',', '.') }} · {{ $item['quantity'] }} item</p>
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

                    <section class="mt-6 flex flex-col items-stretch justify-between gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 sm:flex-row sm:items-center dark:border-zinc-800 dark:bg-zinc-900">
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
