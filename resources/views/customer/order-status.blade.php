<x-app-layout>
    @php
        $badges = [
            'pending' => ['label' => 'Menunggu pembayaran', 'class' => 'bg-amber-50 text-amber-700'],
            'paid' => ['label' => 'Berhasil', 'class' => 'bg-emerald-50 text-emerald-700'],
            'failed' => ['label' => 'Pembayaran gagal', 'class' => 'bg-red-50 text-red-700'],
            'expired' => ['label' => 'Pembayaran kedaluwarsa', 'class' => 'bg-red-50 text-red-700'],
        ];
        $badge = $order->status === \App\Models\CustomerOrder::STATUS_CANCELLED
            ? ['label' => 'Checkout dibatalkan', 'class' => 'bg-slate-100 text-slate-600']
            : ($badges[$order->payment_status] ?? $badges['pending']);
    @endphp

    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-100">Status Pesanan #{{ $order->id }}</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $order->product->nama_produk }}</p>
                </section>

                @if (session('status'))
                    <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800 shadow-sm shadow-emerald-900/5">
                        {{ session('status') }}
                    </div>
                @endif

                <section class="mt-6 max-w-xl rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                    <span class="inline-flex rounded-full {{ $badge['class'] }} px-4 py-2 text-sm font-bold">{{ $badge['label'] }}</span>

                    <div class="mt-5 space-y-3 text-sm text-slate-600 dark:text-zinc-400">
                        <div class="flex justify-between"><span>Jumlah</span><span class="font-bold text-slate-950 dark:text-zinc-50">{{ $order->quantity }}</span></div>
                        <div class="flex justify-between"><span>Subtotal produk</span><span class="font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Biaya layanan ({{ (int) round(\App\Models\CustomerOrder::ADMIN_FEE_RATE * 100) }}%)</span><span class="font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Ongkos kirim{{ $order->shipping_method ? ' (' . $order->shipping_method . ')' : '' }}</span><span class="font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between border-t border-slate-100 pt-3 dark:border-zinc-800"><span>Total Bayar</span><span class="font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Status pesanan</span><span class="font-bold text-slate-950 dark:text-zinc-50">{{ $order->statusLabel() }}</span></div>
                        @if ($order->isPaid())
                            <div class="flex justify-between"><span>Status pengiriman</span><span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $order->fulfillmentBadgeClasses() }}">{{ $order->fulfillmentLabel() }}</span></div>
                        @endif
                    </div>

                    @if ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_SHIPPED)
                        <form method="POST" action="{{ route('customer.orders.complete', $order) }}" class="mt-5">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                Pesanan Diterima
                            </button>
                        </form>
                    @endif

                    @if ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_COMPLETED)
                        @php $review = $order->review; @endphp
                        <div class="mt-5 rounded-xl border border-emerald-100 p-4" x-data="{ rating: {{ $review->rating ?? 0 }} }">
                            <p class="text-sm font-bold text-slate-700">{{ $review ? 'Ulasan Anda' : 'Beri ulasan untuk produk ini' }}</p>

                            @if ($review)
                                <div class="mt-2 flex items-center gap-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="h-5 w-5 {{ $i <= $review->rating ? 'text-amber-500 [&>svg]:fill-current' : 'text-slate-300' }} [&>svg]:h-5 [&>svg]:w-5">
                                            {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                        </span>
                                    @endfor
                                </div>
                                @if ($review->comment)
                                    <p class="mt-2 text-sm text-slate-600">{{ $review->comment }}</p>
                                @endif
                            @else
                                <form method="POST" action="{{ route('customer.orders.review', $order) }}" class="mt-3 space-y-3">
                                    @csrf
                                    <div class="flex items-center gap-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" @click="rating = {{ $i }}" class="h-7 w-7 transition" :class="rating >= {{ $i }} ? 'text-amber-500 [&>svg]:fill-current' : 'text-slate-300'">
                                                <span class="[&>svg]:h-7 [&>svg]:w-7">{!! file_get_contents(resource_path('icons/star.svg')) !!}</span>
                                            </button>
                                        @endfor
                                        <input type="hidden" name="rating" :value="rating">
                                    </div>
                                    <x-input-error :messages="$errors->get('rating')" class="mt-1" />

                                    <textarea name="comment" rows="2" class="block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" placeholder="Ceritakan pengalaman Anda dengan produk ini (opsional)">{{ old('comment') }}</textarea>
                                    <x-input-error :messages="$errors->get('comment')" class="mt-1" />

                                    <button type="submit" :disabled="rating === 0" :class="rating === 0 ? 'cursor-not-allowed opacity-50' : ''" class="flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                        Kirim Ulasan
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif

                    @if ($order->payment_status === 'pending')
                        <div class="mt-5 flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-bold text-amber-700">
                            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Mengecek status pembayaran otomatis…</span>
                        </div>

                        <a href="{{ route('customer.orders.pay', $order) }}" class="mt-4 flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Lanjutkan Pembayaran
                        </a>

                        <form method="POST" action="{{ route('customer.orders.check-status', $order) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                                Cek Status Sekarang
                            </button>
                        </form>

                        <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" class="mt-3" data-confirm="Stok produk akan dikembalikan dan pesanan tidak bisa dilanjutkan." data-confirm-title="Batalkan pesanan ini?" data-confirm-ok="Ya, batalkan">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-center rounded-xl border border-red-200 px-5 py-3 text-sm font-bold text-red-600 transition hover:bg-red-50">
                                Batalkan Pesanan
                            </button>
                        </form>

                        <script>
                            // Silently poll Midtrans (server-side) without reloading the page.
                            // Only reload once the payment has actually settled.
                            (function () {
                                const url = "{{ route('customer.orders.status-json', $order) }}";
                                let attempts = 0;
                                const maxAttempts = 60; // ~5 menit pada interval 5 detik
                                const timer = setInterval(async function () {
                                    if (++attempts > maxAttempts) {
                                        clearInterval(timer);
                                        return;
                                    }
                                    try {
                                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                                        if (!res.ok) return;
                                        const data = await res.json();
                                        if (data.settled) {
                                            clearInterval(timer);
                                            window.location.reload();
                                        }
                                    } catch (e) {
                                        // abaikan error sementara, coba lagi di interval berikutnya
                                    }
                                }, 5000);
                            })();
                        </script>
                    @endif

                    <a href="{{ route('customer.products.index') }}" class="mt-3 flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
                        Lanjut Belanja
                    </a>

                    <form method="POST" action="{{ route('chat.start') }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $order->seller_id }}">
                        <button type="submit" class="flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                            Chat dengan Penjual
                        </button>
                    </form>
                </section>

                @if ($order->isPaid())
                    <x-order-timeline :order="$order" class="mt-6 max-w-xl" />
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
