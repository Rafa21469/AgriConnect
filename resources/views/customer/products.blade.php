<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Produk</h1>
                    <p class="mt-2 text-sm text-emerald-50">Produk mandiri petani dan produk Gapoktan yang sudah diterbitkan tampil di sini.</p>
                </section>

                @if ($products->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🥬</div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-slate-950">Produk masih kosong</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Belum ada produk yang tersedia untuk customer saat ini.</p>
                    </section>
                @else
                    <section class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <article class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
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

                                    <a href="{{ route('customer.products.checkout', $product) }}" class="flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                        Checkout Sekarang
                                    </a>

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
            </main>
        </div>
    </div>
</x-app-layout>
