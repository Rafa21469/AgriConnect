<x-app-layout>
    @php
        $menus = [
            ['label' => 'Dashboard', 'icon' => 'house.svg', 'href' => route('customer.dashboard'), 'active' => request()->routeIs('customer.dashboard')],
            ['label' => 'Produk', 'icon' => 'package.svg', 'href' => route('customer.products.index'), 'active' => request()->routeIs('customer.products.*')],
            ['label' => 'Keranjang', 'icon' => 'shopping-cart.svg', 'href' => route('customer.cart.index'), 'active' => request()->routeIs('customer.cart.*')],
            ['label' => 'Pesanan', 'icon' => 'package.svg', 'href' => '#pesanan', 'active' => false],
            ['label' => 'Favorit', 'icon' => '💚', 'href' => '#favorit', 'active' => false],
            ['label' => 'Pengaturan', 'icon' => 'settings.svg', 'href' => route('profile.edit'), 'active' => false],
        ];

        $stats = [
            ['label' => 'Pesanan', 'value' => '0', 'icon' => '📦', 'caption' => 'Belum ada pesanan aktif'],
            ['label' => 'Favorit', 'value' => '0', 'icon' => '💚', 'caption' => 'Produk tersimpan'],
            ['label' => 'Total Belanja', 'value' => 'Rp 0', 'icon' => '💳', 'caption' => 'Akumulasi transaksi'],
        ];

        $categories = [
            ['name' => 'Sayuran', 'icon' => '🥬'],
            ['name' => 'Buah', 'icon' => '🍊'],
            ['name' => 'Beras', 'icon' => '🌾'],
            ['name' => 'Rempah', 'icon' => '🧄'],
        ];
    @endphp

    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            <aside class="lg:sticky lg:top-5 lg:h-[calc(100vh-2.5rem)] lg:w-72 lg:shrink-0">
                <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-emerald-700 bg-gradient-to-b from-emerald-700 via-green-700 to-emerald-800 text-white shadow-xl shadow-emerald-900/20">
                    <div class="border-b border-white/10 p-5 text-white">
                        <div class="flex items-center gap-3">
                            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white/15 text-xl text-white shadow-lg">
                                🌱
                            </div>
                            <div>
                                <p class="text-lg font-bold text-white">AgriConnect</p>
                                <p class="text-sm text-emerald-50">Customer marketplace</p>
                            </div>
                        </div>
                    </div>

                    <nav class="flex gap-2 overflow-x-auto p-3 lg:flex-1 lg:flex-col lg:overflow-x-visible lg:p-4">
                        @foreach ($menus as $menu)
                            <a
                                href="{{ $menu['href'] }}"
                                class="group flex min-w-max items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition duration-200 {{ $menu['active'] ? 'bg-white text-emerald-800 shadow-lg shadow-emerald-950/15' : 'text-emerald-50 hover:bg-white/12 hover:text-white' }}"
                            >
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

                    <div class="hidden border-t border-white/10 p-4 lg:block">
                        <div class="rounded-2xl bg-white/12 p-4">
                            <p class="text-xs font-semibold uppercase text-emerald-100">Login sebagai</p>
                            <p class="mt-2 truncate font-bold text-white">{{ $user->name }}</p>
                            <p class="truncate text-sm text-emerald-100">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white sm:p-5">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-700">Dashboard Customer</p>
                            <h1 class="mt-1 text-2xl font-bold text-slate-950 dark:text-slate-950 sm:text-3xl">
                                Selamat datang, {{ $user->name }}
                            </h1>
                            <p class="mt-2 max-w-2xl text-sm text-slate-500 dark:text-slate-500">
                                Temukan produk pertanian segar, pantau pesanan, dan simpan produk favorit dalam satu tempat.
                            </p>
                        </div>

                        <div class="flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 dark:border-emerald-100 dark:bg-emerald-50">
                            <div class="grid h-10 w-10 place-items-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-950 dark:text-slate-950">{{ $user->name }}</p>
                                <p class="text-xs font-semibold capitalize text-emerald-700 dark:text-emerald-700">{{ $user->role }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-5 grid gap-4 md:grid-cols-3">
                    @foreach ($stats as $stat)
                        <div class="group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white dark:hover:border-emerald-300">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm font-medium text-slate-500 dark:text-slate-500">{{ $stat['label'] }}</p>
                                    <p class="mt-2 text-3xl font-bold text-slate-950 dark:text-slate-950">{{ $stat['value'] }}</p>
                                </div>
                                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-2xl transition duration-200 group-hover:scale-110 dark:bg-emerald-50">
                                    {{ $stat['icon'] }}
                                </div>
                            </div>
                            <p class="mt-4 text-sm text-slate-500 dark:text-slate-500">{{ $stat['caption'] }}</p>
                        </div>
                    @endforeach
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-[1fr_360px]">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Jelajahi Produk Segar</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-500">Kategori favorit untuk belanja kebutuhan harian.</p>
                            </div>
                            <a href="#produk" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                Belanja Sekarang
                            </a>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            @foreach ($categories as $category)
                                <a href="#produk" class="group rounded-2xl border border-slate-100 bg-slate-50 p-4 transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:bg-emerald-50 dark:border-slate-100 dark:bg-slate-50 dark:hover:border-emerald-300 dark:hover:bg-emerald-50">
                                    <div class="text-3xl transition duration-200 group-hover:scale-110">{{ $category['icon'] }}</div>
                                    <p class="mt-4 font-bold text-slate-950 dark:text-slate-950">{{ $category['name'] }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Lihat pilihan</p>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 p-5 text-white shadow-xl shadow-emerald-900/20">
                        <p class="text-sm font-semibold text-emerald-100">Promo Hari Ini</p>
                        <h2 class="mt-3 text-2xl font-bold">Produk panen segar langsung dari petani lokal.</h2>
                        <p class="mt-3 text-sm leading-6 text-emerald-50">
                            Mulai belanja bahan pangan berkualitas dengan pengalaman marketplace yang cepat dan rapi.
                        </p>
                        <a href="#produk" class="mt-6 inline-flex rounded-xl bg-white px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                            Cari Produk
                        </a>
                    </div>
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-2">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Aktivitas Terbaru</h2>
                            <a href="#pesanan" class="text-sm font-bold text-emerald-700 hover:text-emerald-600 dark:text-emerald-700">Lihat Semua</a>
                        </div>

                        <div class="mt-4 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-5 dark:border-emerald-200 dark:bg-emerald-50/70">
                            <div class="flex gap-4">
                                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white text-xl shadow-sm dark:bg-white">🛍️</div>
                                <div>
                                    <p class="font-bold text-slate-950 dark:text-slate-950">Belum ada transaksi</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Riwayat pembelian dan status pesanan akan tampil di sini.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Ringkasan Akun</h2>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Email</p>
                                <p class="mt-1 truncate font-bold text-slate-950 dark:text-slate-950">{{ $user->email }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Status</p>
                                <p class="mt-1 font-bold text-emerald-700 dark:text-emerald-700">Customer Aktif</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50 sm:col-span-2">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Alamat</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $user->alamat_lengkap ?? 'Alamat belum dilengkapi' }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
