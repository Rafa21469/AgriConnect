<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Favorit</h1>
                    <p class="mt-2 text-sm text-emerald-50">Produk yang Anda simpan untuk dilihat atau dibeli nanti.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100">✕</button>
                    </div>
                @endif

                @if ($products->isEmpty())
                    <section class="mt-6 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-10 text-center dark:border-emerald-200 dark:bg-emerald-50/70">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-white text-3xl shadow-sm dark:bg-white">
                            <span class="h-8 w-8 text-emerald-700 [&>svg]:h-8 [&>svg]:w-8">
                                {!! file_get_contents(resource_path('icons/bookmark.svg')) !!}
                            </span>
                        </div>
                        <p class="mt-4 font-bold text-slate-950 dark:text-slate-950">Belum ada produk favorit</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Tekan ikon bookmark pada produk di katalog untuk menyimpannya di sini.</p>
                        <a href="{{ route('customer.products.index') }}" class="mt-5 inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Jelajahi Produk
                        </a>
                    </section>
                @else
                    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <article class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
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
                                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-48 w-full object-cover">
                                    @else
                                        <div class="grid h-48 w-full place-items-center bg-emerald-50 text-5xl dark:bg-emerald-50">🥬</div>
                                    @endif
                                </a>

                                <div class="space-y-4 p-5">
                                    <div>
                                        <a href="{{ route('customer.products.checkout', $product) }}" class="text-lg font-bold text-slate-950 transition hover:text-emerald-700 dark:text-slate-950">
                                            {{ $product->nama_produk }}
                                        </a>
                                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500 dark:text-slate-500">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                                    </div>

                                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                        <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-500">Harga</p>
                                        <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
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
