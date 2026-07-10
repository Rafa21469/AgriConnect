<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-6" x-data="{ open: false, action: null, showFilters: false }">
                {{-- Top bar: branding line + search --}}
                <section class="flex flex-col gap-4 border-b border-slate-200/70 pb-5 lg:grid lg:grid-cols-3 lg:items-center lg:gap-4 dark:border-zinc-800">
                    <div>
                        <a href="{{ route('customer.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                        <p class="mt-2 text-xs font-bold uppercase tracking-[0.18em] text-emerald-700/80 dark:text-emerald-400/80">AgriConnect — Market</p>
                    </div>
                    <form method="GET" action="{{ route('customer.products.index') }}" class="w-full lg:max-w-3xl lg:justify-self-center">
                        @foreach (['kategori', 'min_price', 'max_price', 'channel', 'sort'] as $keep)
                            @if (filled($filters[$keep] ?? null))
                                <input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">
                            @endif
                        @endforeach
                        <div class="relative">
                            <span class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400 [&>svg]:h-5 [&>svg]:w-5">
                                {!! file_get_contents(resource_path('icons/leafy-green.svg')) !!}
                            </span>
                            <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari produk, petani, dairy, honey…"
                                   class="w-full rounded-full border-slate-200 bg-white py-3 pl-12 pr-16 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                            <button type="submit" aria-label="Cari" title="Cari"
                                    class="absolute right-1.5 top-1/2 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full bg-emerald-700 text-white transition hover:bg-emerald-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="m20 20-3.2-3.2" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Category chips (quick filter) --}}
                @php $catBase = request()->except(['kategori', 'page']); @endphp
                <nav class="mt-5 flex flex-wrap items-center gap-2">
                    <a href="{{ route('customer.products.index', $catBase) }}"
                       class="rounded-full px-4 py-2 text-sm font-bold transition {{ blank($filters['kategori'] ?? null) ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-emerald-50 hover:text-emerald-700 dark:bg-zinc-900 dark:text-zinc-300 dark:ring-zinc-700' }}">
                        Semua
                    </a>
                    @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                        <a href="{{ route('customer.products.index', array_merge($catBase, ['kategori' => $value])) }}"
                           class="rounded-full px-4 py-2 text-sm font-bold transition {{ ($filters['kategori'] ?? '') === $value ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:bg-emerald-50 hover:text-emerald-700 dark:bg-zinc-900 dark:text-zinc-300 dark:ring-zinc-700' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                    <button type="button" @click="showFilters = !showFilters"
                            class="ml-auto inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-600 ring-1 ring-slate-200 transition hover:bg-slate-50 dark:bg-zinc-900 dark:text-zinc-300 dark:ring-zinc-700">
                        <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">{!! file_get_contents(resource_path('icons/sheet.svg')) !!}</span>
                        Filter lanjutan
                    </button>
                </nav>

                {{-- Seasonal spotlight hero --}}
                <section class="relative mt-5 overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-700 to-emerald-900 px-7 py-8 text-white shadow-lg shadow-emerald-900/20 sm:px-10 sm:py-10">
                    <div class="pointer-events-none absolute -right-10 -top-10 h-48 w-48 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 right-16 h-56 w-56 rounded-full bg-amber-400/20 blur-3xl"></div>
                    <div class="relative max-w-xl">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-amber-300">Seasonal Spotlight</p>
                        <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">Panen segar,<br>dipetik pagi ini</h1>
                        <p class="mt-3 max-w-md text-sm leading-6 text-emerald-50/90">Belanja langsung dari petani dan Gapoktan terdekat — harga adil, tanpa perantara.</p>
                        <a href="#market" class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-400 px-6 py-3 text-sm font-bold text-emerald-950 shadow-sm transition hover:bg-amber-300">
                            Jelajahi panen
                        </a>
                    </div>
                </section>

                {{-- Advanced filter (collapsible, preserves full filtering) --}}
                <section x-show="showFilters" x-cloak x-transition class="mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 dark:border-zinc-800 dark:bg-zinc-900" style="display: none;">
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

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100"><x-app-icon name="x.svg" class="[&>svg]:h-4 [&>svg]:w-4" /></button>
                    </div>
                @endif

                {{-- Browse the market --}}
                <section id="market" class="mt-7 scroll-mt-6">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-zinc-50">Jelajahi pasar</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $products->total() }} produk dari petani &amp; Gapoktan terverifikasi</p>
                        </div>
                    </div>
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
                    <section class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 xl:grid-cols-3">
                        @foreach ($products as $product)
                            @php
                                $isFavorited = in_array($product->id, $favoritedIds ?? [], true);
                                $sellerName = $product->gapoktan?->nama_gapoktan ?? $product->user?->name ?? 'AgriConnect';
                                $initials = collect(explode(' ', trim($sellerName)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'AC';
                                $sellerAvatar = $product->user?->avatarUrl();
                            @endphp
                            <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="relative">
                                    {{-- Channel badge --}}
                                    @php $isGapoktanChannel = $product->sales_channel === \App\Models\Product::SALES_CHANNEL_GAPOKTAN; @endphp
                                    <span class="absolute left-3 top-3 z-10 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-xs font-bold shadow-sm backdrop-blur {{ $isGapoktanChannel ? 'text-amber-700 dark:bg-zinc-900/90 dark:text-amber-300' : 'text-emerald-800 dark:bg-zinc-900/90 dark:text-emerald-300' }}">
                                        <span class="h-2 w-2 rounded-full {{ $isGapoktanChannel ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                        {{ $product->salesChannelLabel() }}
                                    </span>
                                    {{-- Favorite toggle (existing feature) --}}
                                    <form method="POST" action="{{ route('customer.favorites.toggle', $product) }}" class="absolute right-3 top-3 z-10">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $isFavorited ? 'Hapus dari favorit' : 'Tambah ke favorit' }}"
                                                aria-label="{{ $isFavorited ? 'Hapus dari favorit' : 'Tambah ke favorit' }}"
                                                class="grid h-9 w-9 place-items-center rounded-full shadow-md backdrop-blur transition {{ $isFavorited ? 'bg-emerald-600 text-white [&>span>svg]:fill-current' : 'bg-white/90 text-slate-600 hover:bg-white hover:text-emerald-700 dark:bg-zinc-900/90 dark:text-zinc-300' }}">
                                            <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">
                                                {!! file_get_contents(resource_path('icons/bookmark.svg')) !!}
                                            </span>
                                        </button>
                                    </form>
                                    <a href="{{ route('customer.products.checkout', $product) }}" class="block">
                                        @if ($product->gambar)
                                            <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.03] sm:h-72">
                                        @else
                                            <x-product-placeholder class="h-40 w-full sm:h-72" />
                                        @endif
                                    </a>
                                </div>

                                <div class="flex flex-1 flex-col gap-2 p-3 sm:gap-3 sm:p-4">
                                    <a href="{{ route('customer.products.checkout', $product) }}" class="text-sm font-bold leading-snug text-slate-950 transition hover:text-emerald-700 sm:text-lg dark:text-zinc-50">
                                        {{ $product->nama_produk }}
                                    </a>

                                    {{-- Seller + rating row --}}
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-2">
                                            @if ($sellerAvatar)
                                                <img src="{{ $sellerAvatar }}" alt="{{ $sellerName }}" class="h-7 w-7 shrink-0 rounded-full object-cover ring-1 ring-emerald-100 dark:ring-zinc-700">
                                            @else
                                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-emerald-600 text-[10px] font-bold text-white">{{ $initials }}</span>
                                            @endif
                                            <span class="truncate text-sm font-semibold text-slate-600 dark:text-zinc-300">{{ $sellerName }}</span>
                                        </div>
                                        @if ($product->reviews_count > 0)
                                            <div class="flex shrink-0 items-center gap-1 text-sm font-bold text-slate-700 dark:text-zinc-200">
                                                <span class="h-4 w-4 text-amber-500 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-current">
                                                    {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                                </span>
                                                {{ number_format($product->reviews_avg_rating, 1) }}
                                            </div>
                                        @else
                                            <span class="shrink-0 text-xs font-semibold text-slate-400">Baru</span>
                                        @endif
                                    </div>

                                    {{-- Meta tags (kategori, stok) --}}
                                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">{{ $product->kategoriLabel() }}</span>
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600 dark:bg-zinc-800 dark:text-zinc-400">{{ $product->stok }} stok</span>
                                    </div>

                                    <p class="hidden line-clamp-2 text-sm leading-6 text-slate-500 sm:block dark:text-zinc-400">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>

                                    {{-- Price + add to cart --}}
                                    <div class="mt-auto flex items-center justify-between gap-3 pt-1">
                                        <a href="{{ route('customer.products.checkout', $product) }}" class="leading-none">
                                            <span class="text-base font-extrabold text-emerald-700 sm:text-xl dark:text-emerald-400">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                                        </a>
                                        <button type="button"
                                                @click="action = '{{ route('customer.cart.add', $product) }}'; open = true"
                                                title="Masukkan ke keranjang"
                                                aria-label="Masukkan ke keranjang"
                                                class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-emerald-700 text-white shadow-md shadow-emerald-700/30 transition hover:bg-emerald-600 sm:h-11 sm:w-11">
                                            <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4 sm:h-5 sm:w-5 sm:[&>svg]:h-5 sm:[&>svg]:w-5">
                                                {!! file_get_contents(resource_path('icons/plus.svg')) !!}
                                            </span>
                                        </button>
                                    </div>

                                    @if ($product->user)
                                        <form method="POST" action="{{ route('chat.start') }}">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $product->user->id }}">
                                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 px-5 py-2.5 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-500/30 dark:text-emerald-400 dark:hover:bg-emerald-500/10">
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
