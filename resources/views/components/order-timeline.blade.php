@props(['order'])

@php
    use App\Models\CustomerOrder;

    // Urutan tahap fulfillment. Indeks dipakai untuk menentukan tahap mana yang
    // sudah dilewati berdasarkan `fulfillment_status` order.
    $order_flow = [
        CustomerOrder::FULFILLMENT_PENDING => 0,
        CustomerOrder::FULFILLMENT_PROCESSING => 1,
        CustomerOrder::FULFILLMENT_SHIPPED => 2,
        CustomerOrder::FULFILLMENT_COMPLETED => 3,
    ];
    $currentFlow = $order_flow[$order->fulfillment_status] ?? 0;

    // Detail kurir gapoktan (hanya tampil bila sudah ditugaskan).
    $courierDetail = null;
    if ($order->hasGapoktanCourier()) {
        if ($order->gapoktan_courier_type === CustomerOrder::COURIER_TYPE_EKSPEDISI) {
            $courierDetail = trim(($order->gapoktan_courier_name ? $order->gapoktan_courier_name . ' · ' : '')
                . ($order->gapoktan_tracking_number ? 'No. resi ' . $order->gapoktan_tracking_number : ''));
        } else {
            $courierDetail = trim('Kurir ' . ($order->gapoktan_courier_name ?? '-')
                . ($order->gapoktan_courier_phone ? ' · ' . $order->gapoktan_courier_phone : ''));
        }
        $courierDetail = $courierDetail !== '' ? $courierDetail : null;
    }

    $ship_icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>';

    // Definisi tiap tahap. `reached` = tahap sudah/sedang berjalan.
    $steps = [
        [
            'label' => 'Dibayar',
            'desc' => 'Pembayaran diterima, pesanan dikonfirmasi.',
            'time' => $order->paid_at,
            'reached' => $order->isPaid(),
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>',
        ],
        [
            'label' => 'Disiapkan',
            'desc' => 'Penjual sedang menyiapkan produk.',
            'time' => $order->processed_at,
            'reached' => $currentFlow >= 1,
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"/><path d="M12 22V12"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="m7.5 4.27 9 5.15"/></svg>',
        ],
        [
            'label' => 'Dikirim',
            'desc' => 'Produk dalam perjalanan ke alamat kamu.',
            'time' => $order->shipped_at,
            'reached' => $currentFlow >= 2,
            'icon' => $ship_icon,
            'detail' => $courierDetail,
        ],
        [
            'label' => 'Sampai',
            'desc' => 'Produk telah diterima. Selesai.',
            'time' => $order->completed_at,
            'reached' => $currentFlow >= 3,
            'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 16 2 2 4-4"/><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0"/><path d="m7.5 4.27 9 5.15"/><polyline points="3.29 7 12 12 20.71 7"/><line x1="12" x2="12" y1="22" y2="12"/></svg>',
        ],
    ];

    $lastIndex = count($steps) - 1;
    // Tahap terakhir yang sudah dicapai = tahap "aktif" saat ini.
    $activeIndex = 0;
    foreach ($steps as $i => $s) {
        if ($s['reached']) {
            $activeIndex = $i;
        }
    }
    $anyReached = collect($steps)->contains(fn ($s) => $s['reached']);
@endphp

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900']) }}>
    <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100">Lacak Pengiriman</h2>

    @if ($order->status === \App\Models\CustomerOrder::STATUS_CANCELLED)
        <p class="mt-3 rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-500 dark:bg-zinc-800 dark:text-zinc-400">
            Pesanan dibatalkan.
        </p>
    @else
        {{-- Baris ikon horizontal dengan garis progres --}}
        <div class="mt-6 flex">
            @foreach ($steps as $i => $step)
                @php
                    $isReached = $step['reached'];
                    $isActive = $i === $activeIndex && $anyReached;
                @endphp
                <div class="relative flex flex-1 flex-col items-center">
                    {{-- Garis penghubung (kiri & kanan), sejajar dengan pusat lingkaran (h-12 → 1.5rem) --}}
                    <div class="pointer-events-none absolute left-0 right-0 top-6 flex">
                        <div class="h-0.5 flex-1 {{ $i === 0 ? 'bg-transparent' : ($isReached ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-zinc-700') }}"></div>
                        <div class="h-0.5 flex-1 {{ $i === $lastIndex ? 'bg-transparent' : (($steps[$i + 1]['reached'] ?? false) ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-zinc-700') }}"></div>
                    </div>

                    {{-- Lingkaran ikon --}}
                    <div class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full transition
                        {{ $isReached ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/25' : 'bg-slate-100 text-slate-400 dark:bg-zinc-800 dark:text-zinc-500' }}
                        {{ $isActive ? 'ring-4 ring-emerald-500/20' : '' }}">
                        <span class="[&>svg]:h-5 [&>svg]:w-5">{!! $step['icon'] !!}</span>
                        @if ($isActive && $activeIndex !== $lastIndex)
                            <span class="absolute -right-0.5 -top-0.5 flex h-3 w-3">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex h-3 w-3 rounded-full bg-emerald-500"></span>
                            </span>
                        @endif
                    </div>

                    <p class="mt-2 text-center text-xs font-bold leading-tight {{ $isReached ? 'text-slate-900 dark:text-zinc-100' : 'text-slate-400 dark:text-zinc-500' }}">
                        {{ $step['label'] }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Riwayat tahap yang sudah dilewati (terbaru di atas) --}}
        <ol class="mt-6 space-y-4 border-t border-slate-100 pt-5 dark:border-zinc-800">
            @forelse (collect($steps)->filter(fn ($s) => $s['reached'])->reverse() as $step)
                <li class="flex gap-3">
                    <span class="mt-1.5 h-2 w-2 flex-shrink-0 rounded-full bg-emerald-500"></span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900 dark:text-zinc-100">
                            {{ $step['label'] }}
                            @if ($step['time'])
                                <span class="ml-2 text-xs font-medium text-slate-400 dark:text-zinc-500">{{ $step['time']->format('d M Y, H:i') }}</span>
                            @endif
                        </p>
                        <p class="mt-0.5 text-sm text-slate-500 dark:text-zinc-400">{{ $step['desc'] }}</p>
                        @if (! empty($step['detail']))
                            <p class="mt-1 text-xs font-semibold text-emerald-700 dark:text-emerald-400">{{ $step['detail'] }}</p>
                        @endif
                    </div>
                </li>
            @empty
                <li class="text-sm text-slate-500 dark:text-zinc-400">Menunggu pesanan diproses penjual…</li>
            @endforelse
        </ol>
    @endif
</section>
