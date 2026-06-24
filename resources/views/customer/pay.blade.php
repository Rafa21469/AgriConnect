<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-zinc-100">Pembayaran</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Selesaikan pembayaran untuk pesanan #{{ $order->id }} via Midtrans.</p>
                </section>

                <section class="mt-6 max-w-xl rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="border-b border-slate-100 pb-4 dark:border-zinc-800">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-950 dark:text-zinc-50">{{ $order->product->nama_produk }}</span>
                            <span class="font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-sm text-slate-500 dark:text-zinc-400">
                            <span>Biaya layanan ({{ (int) round(\App\Models\CustomerOrder::ADMIN_FEE_RATE * 100) }}%)</span>
                            <span>Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-sm text-slate-500 dark:text-zinc-400">
                            <span>Ongkos kirim{{ $order->shipping_method ? ' (' . $order->shipping_method . ')' : '' }}</span>
                            <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="font-bold text-slate-950 dark:text-zinc-50">Total Bayar</span>
                            <span class="text-lg font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-slate-500 dark:text-zinc-400" id="payment-status-text">
                        Klik tombol di bawah untuk membuka pilihan pembayaran (kartu, VA, e-wallet, QRIS).
                    </p>

                    <button id="pay-button" type="button" class="mt-5 w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                        Bayar Sekarang
                    </button>

                    <a href="{{ route('customer.orders.status', $order) }}" class="mt-3 flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
                        Cek Status Pesanan
                    </a>
                </section>
            </main>
        </div>
    </div>

    <script
        src="{{ $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ $clientKey }}"
    ></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            snap.pay(@json($order->snap_token), {
                onSuccess: function () {
                    window.location.href = "{{ route('customer.orders.status', $order) }}";
                },
                onPending: function () {
                    window.location.href = "{{ route('customer.orders.status', $order) }}";
                },
                onError: function () {
                    document.getElementById('payment-status-text').textContent = 'Pembayaran gagal, silakan coba lagi.';
                },
                onClose: function () {
                    document.getElementById('payment-status-text').textContent = 'Kamu menutup jendela pembayaran sebelum menyelesaikan transaksi.';
                }
            });
        });
    </script>
</x-app-layout>
