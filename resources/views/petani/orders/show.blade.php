<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] px-4 py-8 text-slate-900 dark:bg-zinc-950 dark:text-zinc-100 sm:px-6 lg:px-0 lg:py-0">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 lg:flex-row">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-8">
                <div class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.orders.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Daftar Pesanan</a>
                    <h1 class="mt-4 text-2xl font-bold text-slate-900 dark:text-zinc-100">Pesanan #{{ $order->id }}</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>

                @if (session('success'))
                    <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mt-6 grid gap-5 lg:grid-cols-2">
                    <section class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10">
                        <h2 class="text-lg font-bold text-slate-950">Ringkasan Pesanan</h2>
                        <div class="mt-4 space-y-3 text-sm text-slate-600">
                            <div class="flex justify-between"><span>Produk</span><span class="font-bold text-slate-950">{{ $order->product->nama_produk ?? 'Produk dihapus' }}</span></div>
                            <div class="flex justify-between"><span>Jumlah</span><span class="font-bold text-slate-950">{{ $order->quantity }}</span></div>
                            <div class="flex justify-between"><span>Harga satuan</span><span class="font-bold text-slate-950">Rp {{ number_format($order->unit_price, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between"><span>Total</span><span class="font-bold text-slate-950">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between"><span>Status pembayaran</span><span class="font-bold text-emerald-700">Lunas</span></div>
                            <div class="flex justify-between"><span>Status pesanan</span><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $order->fulfillmentBadgeClasses() }}">{{ $order->fulfillmentLabel() }}</span></div>
                        </div>
                    </section>

                    <section class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10">
                        <h2 class="text-lg font-bold text-slate-950">Pengiriman</h2>
                        <div class="mt-4 space-y-3 text-sm text-slate-600">
                            <div><span class="block text-slate-500">Penerima</span><span class="font-bold text-slate-950">{{ $order->recipient_name }}</span></div>
                            <div><span class="block text-slate-500">No. HP</span><span class="font-bold text-slate-950">{{ $order->recipient_phone ?: '-' }}</span></div>
                            <div><span class="block text-slate-500">Alamat</span><span class="font-bold text-slate-950">{{ $order->shipping_address }}</span></div>
                            <div><span class="block text-slate-500">Metode pengiriman</span><span class="font-bold text-slate-950">{{ $order->shipping_method }}</span></div>
                            <div><span class="block text-slate-500">Ongkos kirim (dibayar pembeli)</span><span class="font-bold text-slate-950">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                            @if ($order->note)
                                <div><span class="block text-slate-500">Catatan</span><span class="font-bold text-slate-950">{{ $order->note }}</span></div>
                            @endif
                        </div>

                        <div class="mt-6 flex flex-col gap-3">
                            @if ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_PENDING)
                                <form method="POST" action="{{ route('petani.orders.process', $order) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-amber-400">Proses Pesanan</button>
                                </form>
                            @elseif ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_PROCESSING)
                                <form method="POST" action="{{ route('petani.orders.ship', $order) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-500">Tandai Sudah Dikirim</button>
                                </form>
                            @elseif ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_SHIPPED)
                                <p class="rounded-xl bg-sky-50 px-5 py-3 text-center text-sm font-bold text-sky-700">Menunggu pembeli mengonfirmasi penerimaan.</p>
                            @else
                                <p class="rounded-xl bg-emerald-50 px-5 py-3 text-center text-sm font-bold text-emerald-700">Pesanan selesai. ✓</p>
                            @endif

                            <form method="POST" action="{{ route('chat.start') }}">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $order->customer_id }}">
                                <button type="submit" class="w-full rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Chat dengan Pembeli</button>
                            </form>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
