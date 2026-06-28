<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Favorit</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk yang Anda simpan untuk dilihat atau dibeli nanti.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100"><x-app-icon name="x.svg" class="[&>svg]:h-4 [&>svg]:w-4" /></button>
                    </div>
                @endif

                @if ($products->isEmpty())
                    <section class="mt-6 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-10 text-center dark:border-zinc-700 dark:bg-emerald-500/10">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-white text-3xl shadow-sm dark:bg-zinc-900">
                            <span class="h-8 w-8 text-emerald-700 [&>svg]:h-8 [&>svg]:w-8">
                                {!! file_get_contents(resource_path('icons/bookmark.svg')) !!}
                            </span>
                        </div>
                        <p class="mt-4 font-bold text-slate-950 dark:text-zinc-50">Belum ada produk favorit</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Tekan ikon bookmark pada produk di katalog untuk menyimpannya di sini.</p>
                        <a href="{{ route('customer.products.index') }}" class="mt-5 inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Jelajahi Produk
                        </a>
                    </section>
                @else
                    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <article class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                                <form method="POST" action="{{ route('customer.favorites.toggle', $product) }}" class="absolute right-3 top-3 z-10">
                                    @csrf
                                    <button type="submit" title="Hapus dari favorit" aria-label="Hapus dari favorit"
                                            class="grid h-10 w-10 place-items-center rounded-full bg-emerald-600 text-white shadow-md backdrop-blur transition hover:bg-emerald-500 [&>span>svg]:fill-current">
                                        <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">
                                            {!! file_get_contents(resource_path('icons/bookmark.svg')) !!}
                                        </span>
                                    </button>
                                </form>
                                <a href="{{ route('customer.products.checkout', $product) }}" class="block transition duration-200 hover:opacity-95">
                                    @if ($product->gambar)
                                        <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="h-48 w-full object-cover">
                                    @else
                                        <x-product-placeholder class="h-48 w-full" />
                                    @endif
                                </a>

                                <div class="space-y-4 p-5">
                                    <div>
                                        <a href="{{ route('customer.products.checkout', $product) }}" class="text-lg font-bold text-slate-950 transition hover:text-emerald-700 dark:text-zinc-50">
                                            {{ $product->nama_produk }}
                                        </a>
                                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500 dark:text-zinc-400">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                                    </div>

                                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                        <p class="text-xs font-semibold uppercase text-slate-500 dark:text-zinc-400">Harga</p>
                                        <p class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-500">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                    </div>

                                    <a href="{{ route('customer.products.checkout', $product) }}" class="flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                        Checkout Sekarang
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
