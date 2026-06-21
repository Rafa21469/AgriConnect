<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1" x-data="{ open: false, action: null }">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Produk</h1>
                    <p class="mt-2 text-sm text-emerald-50">Produk mandiri petani dan produk Gapoktan yang sudah diterbitkan tampil di sini.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-5 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100">✕</button>
                    </div>
                @endif

                <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-4 shadow-xl shadow-emerald-900/10 sm:p-5 dark:border-emerald-100 dark:bg-white">
                    <form method="GET" action="{{ route('customer.products.index') }}" class="grid gap-3 md:grid-cols-12">
                        <div class="md:col-span-3">
                            <label class="text-xs font-bold uppercase text-slate-500">Cari Produk</label>
                            <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Nama produk / deskripsi…"
                                   class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="md:col-span-3">
                            <label class="text-xs font-bold uppercase text-slate-500">Kategori</label>
                            <select name="kategori" class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua kategori</option>
                                @foreach (\App\Models\Product::CATEGORIES as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['kategori'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold uppercase text-slate-500">Harga Min</label>
                            <input type="number" name="min_price" min="0" value="{{ $filters['min_price'] }}" placeholder="0"
                                   class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold uppercase text-slate-500">Harga Max</label>
                            <input type="number" name="max_price" min="0" value="{{ $filters['max_price'] }}" placeholder="∞"
                                   class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold uppercase text-slate-500">Jalur</label>
                            <select name="channel" class="mt-1 w-full rounded-xl border-slate-200 text-sm text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua</option>
                                <option value="{{ \App\Models\Product::SALES_CHANNEL_MANDIRI }}" @selected($filters['channel'] === \App\Models\Product::SALES_CHANNEL_MANDIRI)>Jual Mandiri</option>
                                <option value="{{ \App\Models\Product::SALES_CHANNEL_GAPOKTAN }}" @selected($filters['channel'] === \App\Models\Product::SALES_CHANNEL_GAPOKTAN)>Melalui Gapoktan</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-xs font-bold uppercase text-slate-500">Urutkan</label>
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
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                        @php $hasFilter = $filters['q'] !== '' || filled($filters['kategori']) || filled($filters['min_price']) || filled($filters['max_price']) || filled($filters['channel']); @endphp
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🥬</div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-slate-950">{{ $hasFilter ? 'Tidak ada produk yang cocok' : 'Produk masih kosong' }}</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">{{ $hasFilter ? 'Coba ubah kata kunci atau filter pencarianmu.' : 'Belum ada produk yang tersedia untuk customer saat ini.' }}</p>
                        @if ($hasFilter)
                            <a href="{{ route('customer.products.index') }}" class="mt-4 inline-flex rounded-xl border border-emerald-200 px-5 py-2.5 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Reset Filter</a>
                        @endif
                    </section>
                @else
                    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            @php $isFavorited = in_array($product->id, $favoritedIds ?? [], true); @endphp
                            <article class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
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
                                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-48 w-full object-cover">
                                    @else
                                        <div class="grid h-48 w-full place-items-center bg-emerald-50 text-5xl dark:bg-emerald-50">🥬</div>
                                    @endif
                                </a>

                                <div class="space-y-4 p-5">
                                    <div>
                                        <div class="flex items-start justify-between gap-3">
                                            <a href="{{ route('customer.products.checkout', $product) }}" class="min-w-0 text-lg font-bold text-slate-950 transition hover:text-emerald-700 dark:text-slate-950">
                                                {{ $product->nama_produk }}
                                            </a>
                                            <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-50 dark:text-emerald-700">{{ $product->stok }} stok</span>
                                        </div>
                                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500 dark:text-slate-500">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                                    </div>

                                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                        <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-500">Harga</p>
                                        <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                    </div>

                                    <div class="flex flex-wrap gap-2 text-xs font-bold">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 dark:bg-emerald-50 dark:text-emerald-700">{{ $product->salesChannelLabel() }}</span>
                                        @if ($product->gapoktan)
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-700 dark:bg-amber-50 dark:text-amber-700">{{ $product->gapoktan->nama_gapoktan }}</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600 dark:bg-slate-100 dark:text-slate-600">{{ $product->user?->name }}</span>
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
                                            Checkout Sekarang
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
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-3xl">🛒</div>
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
