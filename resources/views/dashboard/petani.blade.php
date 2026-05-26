<x-app-layout>
    @php
        $menus = [
            ['label' => 'Beranda', 'icon' => 'house.svg', 'href' => route('petani.dashboard'), 'active' => true],
            ['label' => 'Produk', 'icon' => 'package.svg', 'href' => route('petani.products.index'), 'active' => false],
            ['label' => 'Tambah Produk', 'icon' => 'package.svg', 'href' => route('petani.products.create'), 'active' => false],
            ['label' => 'Pesanan', 'icon' => 'shopping-cart.svg', 'href' => '#pesanan', 'active' => false],
            ['label' => 'Gapoktan', 'icon' => 'users.svg', 'href' => route('petani.gapoktan.index'), 'active' => request()->routeIs('petani.gapoktan.*')],
            ['label' => 'Notifikasi', 'icon' => 'bell.svg', 'href' => '#notifikasi', 'active' => false],
            ['label' => 'Statistik', 'icon' => '📊', 'href' => '#statistik', 'active' => false],
            ['label' => 'Pengaturan', 'icon' => 'settings.svg', 'href' => route('profile.edit'), 'active' => false],
        ];

        $stats = [
            ['label' => 'Produk Aktif', 'value' => $productCount ?? 0, 'icon' => '🥬', 'caption' => 'Produk siap dijual'],
            ['label' => 'Pesanan Baru', 'value' => '0', 'icon' => '📦', 'caption' => 'Menunggu diproses'],
            ['label' => 'Total Penjualan', 'value' => 'Rp 0', 'icon' => '💰', 'caption' => 'Pendapatan toko'],
            ['label' => 'Rating Toko', 'value' => '4.8', 'icon' => '⭐', 'caption' => 'Kepuasan pembeli'],
        ];

        $quickActions = [
            ['label' => 'Tambah Produk Baru', 'icon' => '➕', 'href' => route('petani.products.create')],
            ['label' => 'Kelola Pesanan', 'icon' => '📦', 'href' => '#pesanan'],
            ['label' => 'Lihat Statistik', 'icon' => '📊', 'href' => '#statistik'],
        ];
    @endphp

    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            <aside class="lg:sticky lg:top-5 lg:h-[calc(100vh-2.5rem)] lg:w-72 lg:shrink-0">
                <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-emerald-700 bg-gradient-to-b from-emerald-700 via-green-700 to-emerald-800 text-white shadow-xl shadow-emerald-900/20">
                    <div class="border-b border-white/10 p-5 text-white">
                        <div class="flex items-center gap-3">
                            <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white/15 p-2 shadow-lg">
                                <img src="{{ asset('icons/agriconnectlogo.png') }}" alt="AgriConnect" class="h-full w-full object-contain">
                            </div>
                            <div>
                                <p class="text-lg font-bold">AgriConnect</p>
                                <p class="text-sm text-emerald-50">Panel Petani</p>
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
                            <p class="text-xs font-semibold uppercase text-emerald-100">Akun Petani</p>
                            <p class="mt-2 truncate font-bold text-white">{{ $user->name }}</p>
                            <p class="truncate text-sm text-emerald-100">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl border border-emerald-100 bg-white shadow-sm shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                    <div class="bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-5 text-white sm:p-6">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-emerald-50">Beranda</p>
                                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                                    Selamat datang, {{ $user->name }}
                                </h1>
                                <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-50">
                                    Kelola etalase produk, pantau pesanan, dan lihat performa toko agribisnis Anda dari satu panel.
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <button type="button" aria-label="Notifikasi" class="relative grid h-12 w-12 place-items-center rounded-2xl bg-white/15 text-white shadow-lg shadow-emerald-900/10 backdrop-blur transition hover:bg-white/25">
                                    <span class="[&>svg]:h-5 [&>svg]:w-5">
                                        {!! file_get_contents(resource_path('icons/bell.svg')) !!}
                                    </span>
                                    <span class="absolute right-3 top-3 h-2.5 w-2.5 rounded-full bg-lime-300 ring-2 ring-emerald-600"></span>
                                </button>

                                <details class="relative">
                                    <summary class="list-none [&::-webkit-details-marker]:hidden">
                                        <span class="flex cursor-pointer items-center gap-3 rounded-2xl bg-white/15 px-4 py-3 text-left backdrop-blur transition hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white/60">
                                            <div class="grid h-11 w-11 place-items-center rounded-full bg-white text-sm font-bold text-emerald-700">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold">{{ $user->name }}</p>
                                                <p class="text-xs font-semibold text-emerald-50">Petani Terverifikasi</p>
                                            </div>
                                            <svg class="h-4 w-4 shrink-0 text-emerald-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </span>
                                    </summary>

                                    <div class="absolute right-0 z-50 mt-2 w-48 overflow-hidden rounded-xl bg-white py-1 text-slate-700 shadow-xl shadow-emerald-950/20 ring-1 ring-black/5">
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-semibold transition hover:bg-emerald-50 hover:text-emerald-700">
                                            Profile
                                        </a>

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf

                                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold transition hover:bg-emerald-50 hover:text-emerald-700">
                                                Log Out
                                            </button>
                                        </form>
                                    </div>
                                </details>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="statistik" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($stats as $stat)
                        <div class="group rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white dark:hover:border-emerald-300">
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
                    <div id="pesanan" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Pesanan Terbaru</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-500">Pantau pembelian yang masuk dari customer.</p>
                            </div>
                            <a href="#pesanan" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">
                                Lihat Semua
                            </a>
                        </div>

                        <div class="mt-5 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 dark:border-emerald-200 dark:bg-emerald-50/70">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-2xl shadow-sm dark:bg-white">📭</div>
                                <div>
                                    <p class="font-bold text-slate-950 dark:text-slate-950">Belum ada pesanan masuk</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
                                        Pesanan pembeli akan muncul di sini lengkap dengan status pembayaran dan pengiriman.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="tambah-produk" class="rounded-2xl bg-gradient-to-br from-emerald-600 to-green-700 p-5 text-white shadow-xl shadow-emerald-900/20">
                        <p class="text-sm font-semibold text-emerald-100">Aksi Utama</p>
                        <h2 class="mt-3 text-2xl font-bold">Tambah produk panen baru ke etalase.</h2>
                        <p class="mt-3 text-sm leading-6 text-emerald-50">
                            Lengkapi nama produk, foto, stok, harga, dan lokasi agar customer mudah menemukan hasil panen Anda.
                        </p>
                        <a href="{{ route('petani.products.create') }}" class="mt-6 inline-flex rounded-xl bg-white px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                            Tambah Produk
                        </a>
                    </div>
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-[1fr_360px]">
                    <div id="produk" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Etalase Produk</h2>
                                <p class="text-sm text-slate-500 dark:text-slate-500">Ringkasan produk yang tampil di marketplace.</p>
                            </div>
                            <a href="{{ route('petani.products.index') }}" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-50 dark:text-emerald-700 dark:hover:bg-emerald-100">{{ $productCount ?? 0 }} Produk</a>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-2xl">🥬</p>
                                <p class="mt-3 font-bold text-slate-950 dark:text-slate-950">Sayuran</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">0 aktif</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-2xl">🍊</p>
                                <p class="mt-3 font-bold text-slate-950 dark:text-slate-950">Buah</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">0 aktif</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-2xl">🌾</p>
                                <p class="mt-3 font-bold text-slate-950 dark:text-slate-950">Beras</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">0 aktif</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Aksi Cepat</h2>
                        <div class="mt-4 space-y-3">
                            @foreach ($quickActions as $action)
                                <a href="{{ $action['href'] }}" class="group flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 font-bold text-emerald-800 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-100 dark:border-emerald-100 dark:bg-emerald-50 dark:text-emerald-800 dark:hover:bg-emerald-100">
                                    <span class="flex items-center gap-3">
                                        <span class="text-lg transition duration-200 group-hover:scale-110">{{ $action['icon'] }}</span>
                                        <span>{{ $action['label'] }}</span>
                                    </span>
                                    <span>→</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-2">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Tips Toko Agribisnis</h2>
                        <div class="mt-4 space-y-3">
                            <div class="flex gap-3 rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                                <span class="text-xl">📷</span>
                                <p class="text-sm text-slate-600 dark:text-slate-600">Gunakan foto produk yang terang dan jelas agar lebih dipercaya pembeli.</p>
                            </div>
                            <div class="flex gap-3 rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                                <span class="text-xl">⚡</span>
                                <p class="text-sm text-slate-600 dark:text-slate-600">Respons pesanan lebih cepat untuk meningkatkan pengalaman customer.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-emerald-100 dark:bg-white">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Profil Petani</h2>
                        <div class="mt-4 flex items-center gap-4">
                            <div class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-2xl text-white shadow-lg shadow-emerald-600/25">
                                🌾
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-lg font-bold text-slate-950 dark:text-slate-950">{{ $user->name }}</p>
                                <p class="truncate text-sm text-slate-500 dark:text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Lokasi</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $user->kabupaten_kota ?? 'Belum diisi' }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                <p class="text-sm text-slate-500 dark:text-slate-500">Bergabung</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $user->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex w-full justify-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Edit Profil
                        </a>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
