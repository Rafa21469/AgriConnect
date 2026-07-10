<x-app-layout>
    @php
        $stats = [
            ['label' => 'Produk Aktif', 'value' => $productCount ?? 0, 'icon' => 'leafy-green.svg', 'caption' => 'Produk siap dijual'],
            ['label' => 'Pesanan Baru', 'value' => $newOrdersCount ?? 0, 'icon' => 'package-check.svg', 'caption' => 'Menunggu diproses'],
            ['label' => 'Total Penjualan', 'value' => 'Rp ' . number_format($totalRevenue ?? 0, 0, ',', '.'), 'icon' => 'credit-card.svg', 'caption' => 'Pendapatan toko'],
            [
                'label' => 'Rating Toko',
                'value' => $storeRatingAvg ? number_format($storeRatingAvg, 1) : '-',
                'icon' => 'star.svg',
                'caption' => $storeRatingCount > 0 ? $storeRatingCount . ' ulasan pembeli' : 'Belum ada ulasan',
                'href' => route('petani.reviews.index'),
            ],
        ];

        $revenueChart = [
            [
                'label' => 'Jual Mandiri',
                'caption' => 'Produk dijual langsung oleh petani',
                'value' => $revenueByChannel[\App\Models\Product::SALES_CHANNEL_MANDIRI] ?? 0,
                'bar' => 'bg-emerald-600',
                'badge' => 'bg-emerald-50 text-emerald-700',
            ],
            [
                'label' => 'Melalui Gapoktan',
                'caption' => 'Kotor — sebelum dipotong komisi gapoktan',
                'value' => $revenueByChannel[\App\Models\Product::SALES_CHANNEL_GAPOKTAN] ?? 0,
                'bar' => 'bg-amber-500',
                'badge' => 'bg-amber-50 text-amber-700',
            ],
        ];

        $quickActions = [
            ['label' => 'Tambah Produk Baru', 'icon' => 'plus.svg', 'href' => route('petani.products.create')],
            ['label' => 'Kelola Pesanan', 'icon' => 'package-check.svg', 'href' => route('petani.orders.index')],
            ['label' => 'Lihat Statistik', 'icon' => 'chart-column-big.svg', 'href' => '#statistik'],
        ];

        $avatarUrl = $user->avatarUrl();
    @endphp

    <div class="dash-home min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900 sm:p-5">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Beranda</p>
                            <h1 class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50 sm:text-3xl">
                                Selamat datang, {{ auth()->user()->name }}
                            </h1>
                            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 dark:text-zinc-400">
                                Kelola etalase produk, pantau pesanan, dan lihat performa toko agribisnis Anda dari satu panel.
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
                                            <p class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">Petani Terverifikasi</p>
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

                <section id="statistik" class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($stats as $stat)
                        @php $statTag = isset($stat['href']) ? 'a' : 'div'; @endphp
                        <{{ $statTag }} @if (isset($stat['href'])) href="{{ $stat['href'] }}" @endif class="group block rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl hover:shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-emerald-300">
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
                            @if (isset($stat['href']))
                                <p class="mt-2 text-xs font-bold text-emerald-700 opacity-0 transition group-hover:opacity-100 dark:text-emerald-400">Lihat ulasan →</p>
                            @endif
                        </{{ $statTag }}>
                    @endforeach
                </section>

                <section class="mt-5 rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Statistik Penjualan</p>
                            <h2 class="mt-1 text-xl font-bold text-slate-950 dark:text-zinc-50">Pendapatan Berdasarkan Jalur Penjualan</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Total pendapatan dihitung dari pesanan customer yang sudah dikonfirmasi.</p>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <div class="rounded-2xl bg-slate-100 px-5 py-4 text-right dark:bg-zinc-800">
                                <p class="text-xs font-bold uppercase text-slate-500 dark:text-zinc-400">Penjualan Kotor (Omzet)</p>
                                <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-slate-400 dark:text-zinc-500">Total nilai produk terjual</p>
                            </div>
                            <div class="rounded-2xl bg-emerald-50 px-5 py-4 text-right dark:bg-emerald-500/10">
                                <p class="text-xs font-bold uppercase text-emerald-700 dark:text-emerald-400">Pendapatan Bersih Toko</p>
                                <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($pendapatanBersihToko ?? 0, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-emerald-700/70 dark:text-emerald-400/70">Take-home, setelah komisi gapoktan</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-8 lg:grid-cols-2">
                        @foreach ($revenueChart as $item)
                            @php
                                $percentage = ($maxRevenue ?? 1) > 0 ? (($item['value'] / $maxRevenue) * 100) : 0;
                                $barHeight = $item['value'] > 0 ? max($percentage, 15) : 0;
                            @endphp

                            <div class="flex flex-col items-center gap-4 rounded-2xl border border-slate-100 bg-gradient-to-b from-white to-slate-50 p-8 dark:border-zinc-800 dark:bg-gradient-to-b dark:from-zinc-900 dark:to-zinc-900">
                                <div class="flex h-80 w-full items-end justify-center">
                                    <div class="flex flex-col items-center gap-4">
                                        <div class="flex h-72 items-end justify-center">
                                            <div class="w-24 rounded-t-2xl {{ $item['bar'] }} shadow-lg transition duration-300 hover:shadow-xl hover:opacity-90" style="height: {{ $barHeight }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-full text-center">
                                    <span class="rounded-full px-3 py-1.5 text-sm font-bold {{ $item['badge'] }}">{{ $item['label'] }}</span>
                                    <p class="mt-3 text-lg font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($item['value'], 0, ',', '.') }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $item['caption'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="mt-5 rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-700 [&>svg]:h-5 [&>svg]:w-5">
                            {!! file_get_contents(resource_path('icons/chart-column-big.svg')) !!}
                        </span>
                        <div>
                            <h2 class="text-xl font-bold text-slate-950 dark:text-zinc-50">Penjualan per Kategori Produk</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Pendapatan dari pesanan terbayar, dikelompokkan berdasarkan kategori produk Anda.</p>
                        </div>
                    </div>

                    @if (($categorySales ?? collect())->isEmpty())
                        <div class="mt-6 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 text-center dark:border-zinc-700 dark:bg-emerald-500/10">
                            <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada data kategori</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Tambahkan produk untuk melihat statistik penjualan per kategori.</p>
                        </div>
                    @else
                        <div class="mt-6 space-y-5">
                            @foreach ($categorySales as $cat)
                                @php
                                    $width = ($maxCategoryRevenue ?? 1) > 0 ? ($cat['revenue'] / $maxCategoryRevenue) * 100 : 0;
                                    $width = $cat['revenue'] > 0 ? max($width, 4) : 0;
                                @endphp
                                <div>
                                    <div class="flex items-end justify-between gap-3">
                                        <span class="text-sm font-bold text-slate-950 dark:text-zinc-50">{{ $cat['label'] }}</span>
                                        <span class="text-sm text-slate-500 dark:text-zinc-400">{{ $cat['qty'] }} terjual · <span class="font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($cat['revenue'], 0, ',', '.') }}</span></span>
                                    </div>
                                    <div class="mt-2 h-3 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-zinc-800">
                                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-700 transition-all duration-500" style="width: {{ $width }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="mt-5 rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="chart-column-big.svg" /></span>
                        <div>
                            <h2 class="text-xl font-bold text-slate-950 dark:text-zinc-50">Tren Harga Pasar</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Harga pasar median per kg (6 bulan terakhir) untuk kategori yang Anda jual, dari transaksi terbayar di platform.</p>
                        </div>
                    </div>

                    @if (($priceTrends ?? collect())->isEmpty())
                        <div class="mt-6 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 text-center dark:border-zinc-700 dark:bg-emerald-500/10">
                            <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada data tren harga</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Tren muncul setelah ada transaksi terbayar pada kategori produk Anda.</p>
                        </div>
                    @else
                        @include('petani.partials.price-trend-combined', ['trends' => $priceTrends])
                        <p class="mt-4 text-[11px] text-slate-400 dark:text-zinc-500">Median harga pasar dihitung dari transaksi seluruh petani di platform, dinormalisasi per kg. Sebagai acuan penetapan harga, bukan jaminan.</p>
                    @endif
                </section>

                <section id="gapoktan" class="mt-5 rounded-2xl border border-amber-100 bg-white p-5 shadow-md shadow-amber-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-700 dark:bg-amber-500/10 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="users.svg" /></span>
                            <div>
                                <h2 class="text-xl font-bold text-slate-950 dark:text-zinc-50">Penjualan via Gapoktan</h2>
                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Riwayat hasil penjualan produk Anda melalui gapoktan, setelah dipotong komisi.</p>
                            </div>
                        </div>
                        <a href="{{ route('petani.gapoktan-sales.index') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl border border-amber-200 px-4 py-2 text-sm font-bold text-amber-700 transition hover:bg-amber-50 dark:border-zinc-700 dark:text-amber-400 dark:hover:bg-zinc-800">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                            <p class="text-xs font-bold uppercase text-emerald-700 dark:text-emerald-400">Hasil Bersih Diterima</p>
                            <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($gapoktanNetTotal ?? 0, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Dari {{ $gapoktanSalesCount ?? 0 }} penjualan via gapoktan</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50 p-4 dark:bg-amber-500/10">
                            <p class="text-xs font-bold uppercase text-amber-700 dark:text-amber-400">Total Komisi Gapoktan</p>
                            <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($gapoktanKomisiTotal ?? 0, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Terkumpul di kas gapoktan</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                            <p class="text-xs font-bold uppercase text-slate-500 dark:text-zinc-400">Total Penjualan Kotor</p>
                            <p class="mt-1 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($gapoktanGrossTotal ?? 0, 0, ',', '.') }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Sebelum potongan komisi</p>
                        </div>
                    </div>

                    {{-- Penjelas relasi: kotor − komisi = bersih, agar tidak rancu dengan
                         angka "Melalui Gapoktan" di grafik pendapatan (yang bersifat kotor). --}}
                    <div class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/60 px-4 py-3 text-sm dark:border-zinc-700 dark:bg-emerald-500/10">
                        <span class="font-semibold text-slate-600 dark:text-zinc-300">Rp {{ number_format($gapoktanGrossTotal ?? 0, 0, ',', '.') }}</span>
                        <span class="text-slate-400 dark:text-zinc-500">kotor</span>
                        <span class="text-slate-400 dark:text-zinc-500">−</span>
                        <span class="font-semibold text-amber-700 dark:text-amber-400">Rp {{ number_format($gapoktanKomisiTotal ?? 0, 0, ',', '.') }}</span>
                        <span class="text-slate-400 dark:text-zinc-500">komisi</span>
                        <span class="text-slate-400 dark:text-zinc-500">=</span>
                        <span class="font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($gapoktanNetTotal ?? 0, 0, ',', '.') }}</span>
                        <span class="text-slate-400 dark:text-zinc-500">bersih diterima</span>
                    </div>

                    @forelse ($gapoktanDisbursements ?? [] as $disbursement)
                        @php
                            $trx = $disbursement->transaction;
                            $produk = $trx?->customerOrder?->product;
                        @endphp
                        <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-amber-100 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $produk->nama_produk ?? 'Produk dihapus' }}</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                                    {{ $disbursement->gapoktan->nama_gapoktan ?? 'Gapoktan' }} ·
                                    {{ optional($disbursement->created_at)->format('d M Y, H:i') }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-4 text-right">
                                <div>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500">Kotor</p>
                                    <p class="text-sm font-semibold text-slate-600 dark:text-zinc-300">Rp {{ number_format($trx->gross_amount ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-amber-500">Komisi{{ $trx ? ' ' . rtrim(rtrim(number_format((float) $trx->komisi_persen, 2, '.', ''), '0'), '.') . '%' : '' }}</p>
                                    <p class="text-sm font-semibold text-amber-700 dark:text-amber-400">- Rp {{ number_format($trx->komisi_amount ?? 0, 0, ',', '.') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-emerald-600 dark:text-emerald-400">Diterima</p>
                                    <p class="text-base font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="mt-5 rounded-2xl border border-dashed border-amber-200 bg-amber-50/70 p-6 dark:border-zinc-700 dark:bg-amber-500/10">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-emerald-600 shadow-sm dark:bg-zinc-900 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="wheat.svg" /></div>
                                <div>
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada penjualan via gapoktan</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                                        Hasil penjualan produk yang Anda terbitkan lewat gapoktan akan muncul di sini, lengkap dengan rincian komisi dan hasil bersih yang Anda terima.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-[1fr_360px]">
                    <div id="pesanan" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Pesanan Terbaru</h2>
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Pantau pembelian yang masuk dari customer.</p>
                            </div>
                            <a href="{{ route('petani.orders.index') }}" class="inline-flex items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
                                Lihat Semua
                            </a>
                        </div>

                        @forelse ($recentOrders ?? [] as $order)
                            <a href="{{ route('petani.orders.show', $order) }}" class="mt-4 flex items-center gap-4 rounded-2xl border border-emerald-100 bg-white p-4 transition hover:border-emerald-300 hover:bg-emerald-50/60 dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="h-12 w-12 shrink-0 overflow-hidden rounded-2xl bg-emerald-50 shadow-sm dark:bg-emerald-500/10">
                                    @if ($order->product?->gambar)
                                        <img src="{{ $order->product->gambar_url }}" alt="{{ $order->product->nama_produk }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="grid h-full w-full place-items-center text-emerald-600 [&>svg]:h-6 [&>svg]:w-6"><x-app-icon name="package.svg" /></div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-bold text-slate-950 dark:text-zinc-50">{{ $order->product->nama_produk ?? 'Produk dihapus' }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                                        {{ $order->quantity }} item · {{ $order->customer->name ?? 'Pembeli' }} · {{ optional($order->paid_at)->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                    <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $order->fulfillmentBadgeClasses() }}">{{ $order->fulfillmentLabel() }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="mt-5 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 dark:border-zinc-700 dark:bg-emerald-500/10">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                    <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-emerald-600 shadow-sm dark:bg-zinc-900 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="package.svg" /></div>
                                    <div>
                                        <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada pesanan masuk</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">
                                            Pesanan pembeli akan muncul di sini lengkap dengan status pembayaran dan pengiriman.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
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
                    <div id="produk" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Etalase Produk</h2>
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Ringkasan produk yang tampil di marketplace.</p>
                            </div>
                            <a href="{{ route('petani.products.index') }}" class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:hover:bg-emerald-100">{{ $productCount ?? 0 }} Produk</a>
                        </div>

                        @php
                            $etalaseCategories = [
                                ['name' => 'Sayuran', 'icon' => 'leafy-green.svg', 'kategori' => 'sayuran'],
                                ['name' => 'Buah', 'icon' => 'apple.svg', 'kategori' => 'buah_buahan'],
                                ['name' => 'Gandum', 'icon' => 'wheat.svg', 'kategori' => 'biji_serealia'],
                                ['name' => 'Rempah', 'icon' => 'seasoning.svg', 'kategori' => 'rempah'],
                            ];
                        @endphp
                        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($etalaseCategories as $category)
                                <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                    <p class="text-2xl text-emerald-700"><x-app-icon :name="$category['icon']" class="grid place-items-center [&>svg]:h-6 [&>svg]:w-6" /></p>
                                    <p class="mt-3 font-bold text-slate-950 dark:text-zinc-50">{{ $category['name'] }}</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $categoryCounts[$category['kategori']] ?? 0 }} aktif</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Aksi Cepat</h2>
                        <div class="mt-4 space-y-3">
                            @foreach ($quickActions as $action)
                                <a href="{{ $action['href'] }}" class="group flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 font-bold text-emerald-800 transition duration-200 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-100 dark:border-zinc-800 dark:bg-emerald-500/10 dark:text-emerald-300 dark:hover:bg-emerald-100">
                                    <span class="flex items-center gap-3">
                                        <span class="text-lg transition duration-200 group-hover:scale-110"><x-app-icon :name="$action['icon']" class="grid place-items-center [&>svg]:h-5 [&>svg]:w-5" /></span>
                                        <span>{{ $action['label'] }}</span>
                                    </span>
                                    <span>→</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="mt-5 grid gap-5 xl:grid-cols-2">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Tips Toko Agribisnis</h2>
                        <div class="mt-4 space-y-3">
                            <div class="flex gap-3 rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                                <span class="text-emerald-600 [&>svg]:h-6 [&>svg]:w-6"><x-app-icon name="camera.svg" /></span>
                                <p class="text-sm text-slate-600 dark:text-zinc-400">Gunakan foto produk yang terang dan jelas agar lebih dipercaya pembeli.</p>
                            </div>
                            <div class="flex gap-3 rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                                <span class="text-emerald-600 [&>svg]:h-6 [&>svg]:w-6"><x-app-icon name="send.svg" /></span>
                                <p class="text-sm text-slate-600 dark:text-zinc-400">Respons pesanan lebih cepat untuk meningkatkan pengalaman customer.</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-50">Profil Petani</h2>
                        <div class="mt-4 flex items-center gap-4">
                            <div class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/25 [&>svg]:h-8 [&>svg]:w-8">
                                <x-app-icon name="wheat.svg" />
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-lg font-bold text-slate-950 dark:text-zinc-50">{{ auth()->user()->name }}</p>
                                <p class="truncate text-sm text-slate-500 dark:text-zinc-400">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Lokasi</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-zinc-50">{{ auth()->user()->kabupaten_kota ?? 'Belum diisi' }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                <p class="text-sm text-slate-500 dark:text-zinc-400">Bergabung</p>
                                <p class="mt-1 font-bold text-slate-950 dark:text-zinc-50">{{ auth()->user()->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex w-full justify-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500 dark:bg-gradient-to-r dark:from-zinc-700 dark:to-zinc-800 dark:hover:from-slate-600 dark:hover:to-slate-700">
                            Edit Profil
                        </a>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
