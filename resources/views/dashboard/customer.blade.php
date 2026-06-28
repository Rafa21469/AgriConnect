<x-app-layout>
    @php
        $stats = [
            ['label' => 'Pesanan', 'value' => number_format($paidOrdersCount, 0, ',', '.'), 'icon' => 'package-check.svg', 'caption' => $paidOrdersCount > 0 ? 'Pesanan berhasil dibayar' : 'Belum ada pesanan aktif', 'href' => route('customer.orders.index')],
            ['label' => 'Favorit', 'value' => $favoritesCount ?? 0, 'icon' => 'bookmark.svg', 'caption' => 'Produk tersimpan', 'href' => route('customer.favorites.index')],
            ['label' => 'Total Belanja', 'value' => 'Rp ' . number_format($totalSpending, 0, ',', '.'), 'icon' => 'credit-card.svg', 'caption' => 'Akumulasi transaksi', 'href' => null],
        ];

        $categories = [
            ['name' => 'Sayuran', 'icon' => 'leafy-green.svg', 'kategori' => 'sayuran'],
            ['name' => 'Buah', 'icon' => 'apple.svg', 'kategori' => 'buah_buahan'],
            ['name' => 'Gandum', 'icon' => 'wheat.svg', 'kategori' => 'biji_serealia'],
            ['name' => 'Rempah', 'icon' => 'seasoning.svg', 'kategori' => 'rempah'],
        ];

        $avatarUrl = $user->avatarUrl();
    @endphp

    <div class="dash-home min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900 sm:p-5">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Beranda</p>
                            <h1 class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50 sm:text-3xl">
                                Selamat datang, {{ $user->name }}
                            </h1>
                            <p class="mt-2 max-w-2xl text-sm text-slate-500 dark:text-zinc-400">
                                Temukan produk pertanian segar, pantau pesanan, dan simpan produk favorit dalam satu tempat.
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-notification-bell aria-label="Notifikasi" class="acct-panel border border-emerald-100 bg-emerald-50 text-emerald-700 shadow-sm shadow-emerald-900/5 hover:bg-emerald-100 focus:ring-emerald-500/30" />

                            <details class="relative">
                                <summary class="list-none [&::-webkit-details-marker]:hidden">
                                    <span class="acct-panel flex cursor-pointer items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-left shadow-sm shadow-emerald-900/5 transition hover:bg-emerald-100 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 dark:border-zinc-800 dark:bg-emerald-500/10 dark:hover:bg-emerald-100">
                                        @if ($avatarUrl)
                                            <x-image-preview :src="$avatarUrl" :alt="'Foto profil ' . $user->name" class="h-10 w-10 rounded-full ring-2 ring-white/80" />
                                        @else
                                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-emerald-600 text-sm font-bold text-white">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-950 dark:text-zinc-50">{{ $user->name }}</p>
                                            <p class="text-xs font-semibold capitalize text-emerald-700 dark:text-emerald-400">{{ $user->role }}</p>
                                        </div>
                                        <svg class="h-4 w-4 shrink-0 text-emerald-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </summary>

                                <div class="absolute right-0 z-50 mt-2 w-48 overflow-hidden rounded-xl bg-white py-1 text-slate-700 shadow-xl shadow-emerald-950/15 ring-1 ring-black/5 dark:bg-zinc-900 dark:text-zinc-300 dark:shadow-black/40 dark:ring-white/10">
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm font-semibold transition hover:bg-emerald-50 hover:text-emerald-700 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-400">
                                        Profile
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <button type="submit" class="block w-full px-4 py-2 text-left text-sm font-semibold transition hover:bg-emerald-50 hover:text-emerald-700 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-400">
                                            Log Out
                                        </button>
                                    </form>

                                    <x-theme-toggle />
                                </div>
                            </details>
                        </div>
                    </div>
                </section>

                <section class="mt-5 grid gap-4 md:grid-cols-3">
                    @foreach ($stats as $stat)
                        <{{ $stat['href'] ? 'a' : 'div' }}
                            @if ($stat['href']) href="{{ $stat['href'] }}" @endif
                            class="group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-emerald-300"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-sm font-medium text-slate-500 dark:text-zinc-400">{{ $stat['label'] }}</p>
                                    <p class="mt-2 text-3xl font-bold text-slate-950 dark:text-zinc-50">{{ $stat['value'] }}</p>
                                </div>
                                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-2xl text-emerald-700 transition duration-200 group-hover:scale-110 dark:bg-emerald-500/10">
                                    <x-app-icon :name="$stat['icon']" class="grid place-items-center [&>svg]:h-6 [&>svg]:w-6" />
                                </div>
                            </div>
                            <p class="mt-4 text-sm text-slate-500 dark:text-zinc-400">{{ $stat['caption'] }}</p>
                        </{{ $stat['href'] ? 'a' : 'div' }}>
                    @endforeach
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-[1fr_360px]">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <div>
                            <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Jelajahi Produk Segar</h2>
                            <p class="text-sm text-slate-500 dark:text-zinc-400">Kategori favorit untuk belanja kebutuhan harian.</p>
                        </div>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            @foreach ($categories as $category)
                                <a href="{{ route('customer.products.index', ['kategori' => $category['kategori']]) }}" class="home-cat group rounded-2xl border border-slate-100 bg-slate-50 p-4 transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:bg-emerald-50 dark:border-zinc-800 dark:bg-zinc-800 dark:hover:border-emerald-300 dark:hover:bg-emerald-50">
                                    <div class="text-3xl text-emerald-700 transition duration-200 group-hover:scale-110"><x-app-icon :name="$category['icon']" class="grid place-items-center [&>svg]:h-8 [&>svg]:w-8" /></div>
                                    <p class="mt-4 font-bold text-slate-950 dark:text-zinc-50">{{ $category['name'] }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Lihat pilihan</p>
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
                        <a href="{{ route('customer.products.index') }}" class="mt-6 inline-flex rounded-xl bg-white px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                            Cari Produk
                        </a>
                    </div>
                </section>

                <section class="mt-5">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Aktivitas Terbaru</h2>
                            <a href="{{ route('customer.products.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-600 dark:text-emerald-400">Belanja Lagi</a>
                        </div>

                        @forelse ($recentOrders as $order)
                            <a href="{{ route('customer.orders.status', $order) }}" class="mt-4 flex items-center gap-4 rounded-2xl border border-emerald-100 bg-white p-4 transition hover:border-emerald-300 hover:bg-emerald-50/60 dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="h-11 w-11 shrink-0 overflow-hidden rounded-2xl bg-emerald-50 shadow-sm dark:bg-emerald-500/10">
                                    @if ($order->product?->gambar)
                                        <img src="{{ $order->product->gambar_url }}" alt="{{ $order->product->nama_produk }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full w-full place-items-center text-emerald-600 [&>svg]:h-6 [&>svg]:w-6"><x-app-icon name="shopping-cart.svg" /></div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $order->product->nama_produk ?? 'Produk dihapus' }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $order->quantity }} item · {{ $order->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
                                    @php
                                        if ($order->status === \App\Models\CustomerOrder::STATUS_CANCELLED) {
                                            $activityBadge = ['label' => 'Checkout Dibatalkan', 'class' => 'bg-slate-100 text-slate-600'];
                                        } elseif ($order->payment_status === \App\Models\CustomerOrder::PAYMENT_STATUS_PAID) {
                                            $activityBadge = ['label' => 'Lunas', 'class' => 'paid-badge bg-emerald-50 text-emerald-700'];
                                        } else {
                                            $activityBadge = ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700'];
                                        }
                                    @endphp
                                    <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $activityBadge['class'] }}">
                                        {{ $activityBadge['label'] }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="mt-4 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-5 dark:border-zinc-700 dark:bg-emerald-500/10">
                                <div class="flex gap-4">
                                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-white text-emerald-600 shadow-sm dark:bg-zinc-900 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="shopping-cart.svg" /></div>
                                    <div>
                                        <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada transaksi</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Riwayat pembelian dan status pesanan akan tampil di sini.</p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
