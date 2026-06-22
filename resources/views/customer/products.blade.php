<x-app-layout>
    <div class="min-h-screen bg-slate-50 text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5" x-data="{ open: false, action: null }">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Produk</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk mandiri petani dan produk Gapoktan yang sudah diterbitkan tampil di sini.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100">✕</button>
                    </div>
                @endif

                <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm shadow-emerald-900/5 sm:p-5 dark:border-zinc-800 dark:bg-zinc-900">
                    <form method="GET" action="{{ route('customer.products.index') }}" class="grid gap-3 md:grid-cols-12">
                        <div class="md:col-span-3">
                            <label class="text-xs font-semibold uppercase text-slate-500">Cari Produk</label>
                            <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Nama produk / deskripsi…"
                                   class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="md:col-span-3">
                            <label class="text-xs font-semibold uppercase text-slate-500">Kategori</label>
                            <select name="kategori" class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua kategori</option>
                                @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['kategori'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold uppercase text-slate-500">Harga Min</label>
                            <input type="number" name="min_price" min="0" value="{{ $filters['min_price'] }}" placeholder="0"
                                   class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold uppercase text-slate-500">Harga Max</label>
                            <input type="number" name="max_price" min="0" value="{{ $filters['max_price'] }}" placeholder="∞"
                                   class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold uppercase text-slate-500">Jalur</label>
                            <select name="channel" class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua</option>
                                <option value="{{ \App\Models\Product::SALES_CHANNEL_MANDIRI }}" @selected($filters['channel'] === \App\Models\Product::SALES_CHANNEL_MANDIRI)>Jual Mandiri</option>
                                <option value="{{ \App\Models\Product::SALES_CHANNEL_GAPOKTAN }}" @selected($filters['channel'] === \App\Models\Product::SALES_CHANNEL_GAPOKTAN)>Melalui Gapoktan</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-semibold uppercase text-slate-500">Urutkan</label>
                            <select name="sort" class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru</option>
                                <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga Termurah</option>
                                <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga Termahal</option>
                            </select>
                        </div>
                        <div class="flex items-end gap-2 md:col-span-12">
                            <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('customer.products.index') }}" class="rounded-xl border border-emerald-200 px-5 py-2.5 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                                Reset
                            </a>
                        </div>
                    </form>
                </section>

                @if ($products->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        @php $hasFilter = $filters['q'] !== '' || filled($filters['kategori']) || filled($filters['min_price']) || filled($filters['max_price']) || filled($filters['channel']); @endphp
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10">
                            <span class="h-8 w-8 [&>svg]:h-8 [&>svg]:w-8">{!! file_get_contents(resource_path('icons/leafy-green.svg')) !!}</span>
                        </div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-zinc-50">{{ $hasFilter ? 'Tidak ada produk yang cocok' : 'Produk masih kosong' }}</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">{{ $hasFilter ? 'Coba ubah kata kunci atau filter pencarianmu.' : 'Belum ada produk yang tersedia untuk customer saat ini.' }}</p>
                        @if ($hasFilter)
                            <a href="{{ route('customer.products.index') }}" class="mt-4 inline-flex rounded-xl border border-emerald-200 px-5 py-2.5 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Reset Filter</a>
                        @endif
                    </section>
                @else
                    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            @php $isFavorited = in_array($product->id, $favoritedIds ?? [], true); @endphp
                            <article class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                                <form method="POST" action="{{ route('customer.favorites.toggle', $product) }}" class="absolute right-3 top-3 z-10">
                                    @csrf
                                    <button type="submit"
                                            title="{{ $isFavorited ? 'Hapus dari favorit' : 'Tambah ke favorit' }}"
                                            aria-label="{{ $isFavorited ? 'Hapus dari favorit' : 'Tambah ke favorit' }}"
                                            class="grid h-10 w-10 place-items-center rounded-full shadow-md backdrop-blur transition {{ $isFavorited ? 'bg-emerald-600 text-white [&>span>svg]:fill-current' : 'bg-white/90 text-slate-600 hover:bg-white hover:text-emerald-700' }}">
                                        <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">
                                            {!! file_get_contents(resource_path('icons/bookmark.svg')) !!}
                                        </span>
                                    </button>
                                </form>
                                <a href="{{ route('customer.products.checkout', $product) }}" class="block transition duration-200 hover:opacity-95">
                                    @if ($product->gambar)
                                        <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="h-72 w-full object-cover">
                                    @else
                                        <x-product-placeholder class="h-72 w-full" />
                                    @endif
                                </a>

                                <div class="space-y-4 p-5">
                                    <div>
                                        <div class="flex items-start justify-between gap-3">
                                            <a href="{{ route('customer.products.checkout', $product) }}" class="min-w-0 text-lg font-bold text-slate-950 transition hover:text-emerald-700 dark:text-zinc-50">
                                                {{ $product->nama_produk }}
                                            </a>
                                            <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">{{ $product->stok }} stok</span>
                                        </div>
                                        @if ($product->reviews_count > 0)
                                            <div class="mt-1 flex items-center gap-1 text-sm font-bold text-slate-700">
                                                <span class="h-4 w-4 text-amber-500 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-current">
                                                    {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                                </span>
                                                {{ number_format($product->reviews_avg_rating, 1) }}
                                                <span class="font-semibold text-slate-400">· {{ $product->reviews_count }} ulasan</span>
                                            </div>
                                        @endif
                                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500 dark:text-zinc-400">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                                    </div>

                                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">{{ $product->salesChannelLabel() }}</span>
                                        @if ($product->gapoktan)
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">{{ $product->gapoktan->nama_gapoktan }}</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600 dark:bg-zinc-800 dark:text-zinc-400">{{ $product->user?->name }}</span>
                                        @endif
                                    </div>

                                    <div class="flex gap-2">
                                        <button type="button"
                                                @click="action = '{{ route('customer.cart.add', $product) }}'; open = true"
                                                title="Masukkan ke keranjang"
                                                aria-label="Masukkan ke keranjang"
                                                class="grid h-12 w-12 shrink-0 place-items-center rounded-xl border border-emerald-200 text-emerald-700 transition hover:bg-emerald-50">
                                            <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">
                                                {!! file_get_contents(resource_path('icons/shopping-cart.svg')) !!}
                                            </span>
                                        </button>
                                        <a href="{{ route('customer.products.checkout', $product) }}" class="flex flex-1 items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        </a>
                                    </div>

                                    @if ($product->user)
                                        <form method="POST" action="{{ route('chat.start') }}">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $product->user->id }}">
                                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                                                <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">
                                                    {!! file_get_contents(resource_path('icons/chat.svg')) !!}
                                                </span>
                                                Chat dengan Petani
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                @endif

                <div x-show="open" x-cloak x-transition.opacity
                     @keydown.escape.window="open = false"
                     @click.self="open = false"
                     class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" style="display: none;">
                    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <span class="h-7 w-7 [&>svg]:h-7 [&>svg]:w-7">{!! file_get_contents(resource_path('icons/shopping-cart.svg')) !!}</span>
                        </div>
                        <h3 class="mt-4 text-center text-lg font-bold text-slate-950">Masukkan ke Keranjang</h3>
                        <p class="mt-2 text-center text-sm text-slate-500">Apakah Anda ingin memasukkan produk ke dalam keranjang?</p>
                        <form method="POST" :action="action" class="mt-6 flex gap-3">
                            @csrf
                            <button type="button" @click="open = false" class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50">Batal</button>
                            <button type="submit" class="flex-1 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Ya, masukkan</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
