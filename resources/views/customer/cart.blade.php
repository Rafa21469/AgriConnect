<x-app-layout>
    @php
        $menus = [
            ['label' => 'Beranda', 'icon' => 'house.svg', 'href' => route('customer.dashboard'), 'active' => request()->routeIs('customer.dashboard')],
            ['label' => 'Produk', 'icon' => 'package.svg', 'href' => route('customer.products.index'), 'active' => request()->routeIs('customer.products.*')],
            ['label' => 'Keranjang', 'icon' => 'shopping-cart.svg', 'href' => route('customer.cart.index'), 'active' => request()->routeIs('customer.cart.*')],
            ['label' => 'Pesanan', 'icon' => 'package.svg', 'href' => '#pesanan', 'active' => false],
            ['label' => 'Notifikasi', 'icon' => 'bell.svg', 'href' => '#notifikasi', 'active' => false],
            ['label' => 'Favorit', 'icon' => '💚', 'href' => '#favorit', 'active' => false],
            ['label' => 'Agrivo AI', 'icon' => 'bot.svg', 'href' => route('customer.agrivo-ai'), 'active' => request()->routeIs('customer.agrivo-ai')],
            ['label' => 'Pengaturan', 'icon' => 'settings.svg', 'href' => route('profile.edit'), 'active' => false],
        ];
    @endphp

    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            <aside class="lg:sticky lg:top-5 lg:h-[calc(100vh-2.5rem)] lg:w-72 lg:shrink-0">
                <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-emerald-700 bg-gradient-to-b from-emerald-700 via-green-700 to-emerald-800 text-white shadow-xl shadow-emerald-900/20">
                    <div class="border-b border-white/10 p-5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15 p-2 text-white shadow-lg">
                                <img src="{{ asset('icons/agriconnectlogo.png') }}" alt="AgriConnect" class="h-full w-full object-contain">
                            </div>
                            <div>
                                <p class="text-lg font-bold text-white">AgriConnect</p>
                                <p class="text-sm text-emerald-50">Marketplace pembeli</p>
                            </div>
                        </div>
                    </div>

                    <nav class="flex gap-2 overflow-x-auto p-3 lg:flex-1 lg:flex-col lg:overflow-x-visible lg:p-4">
                        @foreach ($menus as $menu)
                            <a href="{{ $menu['href'] }}" class="group flex min-w-max items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition duration-200 {{ $menu['active'] ? 'bg-white text-emerald-800 shadow-lg shadow-emerald-950/15' : 'text-emerald-50 hover:bg-white/12 hover:text-white' }}">
                                <span class="grid h-5 w-5 place-items-center text-lg leading-none transition duration-200 group-hover:scale-110 [&>svg]:h-5 [&>svg]:w-5">
                                    @if (str_ends_with($menu['icon'], '.svg') && file_exists(resource_path('icons/' . $menu['icon'])))
                                        {!! file_get_contents(resource_path('icons/' . $menu['icon'])) !!}
                                    @else
                                        {{ $menu['icon'] }}
                                    @endif
                                </span>
                                <span>{{ $menu['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Keranjang</h1>
                    <p class="mt-2 text-sm text-emerald-50">Produk yang ingin dibeli akan tampil di halaman ini.</p>
                </section>

                <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🛒</div>
                    <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-slate-950">Keranjang masih kosong</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Belum ada produk yang ditambahkan ke keranjang.</p>
                    <a href="{{ route('customer.products.index') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                        Lihat Produk
                    </a>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
