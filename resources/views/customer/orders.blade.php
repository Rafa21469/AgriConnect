<x-app-layout>
    @php
        $paymentBadges = [
            'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-50 text-amber-700'],
            'paid' => ['label' => 'Berhasil', 'class' => 'bg-emerald-50 text-emerald-700'],
            'failed' => ['label' => 'Pembayaran Gagal', 'class' => 'bg-red-50 text-red-700'],
            'expired' => ['label' => 'Kedaluwarsa', 'class' => 'bg-red-50 text-red-700'],
        ];

        $tabs = [
            '' => 'Semua',
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Berhasil',
            'failed' => 'Gagal/Kedaluwarsa',
        ];

        $tabCount = fn (string $key) => match ($key) {
            'pending' => (int) ($counts['pending'] ?? 0),
            'paid' => (int) ($counts['paid'] ?? 0),
            'failed' => (int) ($counts['failed'] ?? 0) + (int) ($counts['expired'] ?? 0),
            default => (int) $counts->sum(),
        };
    @endphp

    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Aktivitas</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Status pesanan dan riwayat transaksi yang sudah Anda lakukan.</p>
                </section>

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($tabs as $value => $label)
                        <a href="{{ route('customer.orders.index', array_filter(['status' => $value])) }}"
                           class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-bold transition {{ (string) $filter === (string) $value ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'border border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                            {{ $label }}
                            @if ($tabCount($value) > 0)
                                <span class="rounded-full px-2 text-xs {{ (string) $filter === (string) $value ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-700' }}">{{ $tabCount($value) }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                @if ($orders->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10">
                            <span class="h-8 w-8 [&>svg]:h-8 [&>svg]:w-8">{!! file_get_contents(resource_path('icons/file-text.svg')) !!}</span>
                        </div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-zinc-50">Belum ada aktivitas</h2>
                        <p class="mt-2 text-sm text-slate-500 dark:text-zinc-400">Pesanan dan transaksi yang Anda lakukan akan muncul di sini.</p>
                        <a href="{{ route('customer.products.index') }}" class="mt-4 inline-flex rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Mulai Belanja</a>
                    </section>
                @else
                    <section class="mt-6 space-y-4">
                        @foreach ($orders as $order)
                            @php
                                $badge = $order->status === \App\Models\CustomerOrder::STATUS_CANCELLED
                                    ? ['label' => 'Checkout Dibatalkan', 'class' => 'bg-slate-100 text-slate-600']
                                    : ($paymentBadges[$order->payment_status] ?? $paymentBadges['pending']);
                            @endphp
                            <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-emerald-50">
                                        @if ($order->product && $order->product->gambar)
                                            <x-image-preview :src="$order->product->gambar_url" :alt="$order->product->nama_produk" class="h-20 w-20" />
                                        @else
                                            <x-product-placeholder icon-class="h-2/5 w-2/5" />
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-semibold text-slate-400">#{{ $order->id }}</span>
                                            <span class="inline-flex rounded-full {{ $badge['class'] }} px-3 py-1 text-xs font-semibold">{{ $badge['label'] }}</span>
                                            @if ($order->isPaid())
                                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $order->fulfillmentBadgeClasses() }}">{{ $order->fulfillmentLabel() }}</span>
                                            @endif
                                        </div>
                                        <p class="mt-1 truncate text-lg font-bold text-slate-950 dark:text-zinc-50">{{ $order->product->nama_produk ?? 'Produk dihapus' }}</p>
                                        <p class="text-sm text-slate-500 dark:text-zinc-400">
                                            {{ $order->quantity }} item · Penjual {{ $order->seller->name ?? '-' }} · {{ $order->created_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 flex-col items-stretch gap-2 sm:items-end">
                                        <p class="text-lg font-bold text-emerald-700">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
                                        <p class="text-xs text-slate-400">Termasuk biaya layanan Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</p>
                                        <div class="flex gap-2">
                                            @if ($order->payment_status === \App\Models\CustomerOrder::PAYMENT_STATUS_PENDING && $order->status !== \App\Models\CustomerOrder::STATUS_CANCELLED)
                                                <a href="{{ route('customer.orders.pay', $order) }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Bayar Sekarang</a>
                                            @endif
                                            <a href="{{ route('customer.orders.status', $order) }}" class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Lihat Status</a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <div class="mt-6">
                        {{ $orders->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
