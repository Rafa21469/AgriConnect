<x-app-layout>
    @php
        $badges = [
            'pending' => ['label' => 'Menunggu pembayaran', 'class' => 'bg-amber-50 text-amber-700'],
            'paid' => ['label' => 'Berhasil', 'class' => 'bg-emerald-50 text-emerald-700'],
            'failed' => ['label' => 'Pembayaran gagal', 'class' => 'bg-red-50 text-red-700'],
            'expired' => ['label' => 'Pembayaran kedaluwarsa', 'class' => 'bg-red-50 text-red-700'],
        ];
        $badge = $badges[$order->payment_status] ?? $badges['pending'];
    @endphp

    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <h1 class="text-3xl font-bold text-white">Status Pesanan #{{ $order->id }}</h1>
                    <p class="mt-2 text-sm text-emerald-50">{{ $order->product->nama_produk }}</p>
                </section>

                @if (session('status'))
                    <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800 shadow-sm shadow-emerald-900/5">
                        {{ session('status') }}
                    </div>
                @endif

                <section class="mt-6 max-w-xl rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    <span class="inline-flex rounded-full {{ $badge['class'] }} px-4 py-2 text-sm font-bold">{{ $badge['label'] }}</span>

                    <div class="mt-5 space-y-3 text-sm text-slate-600 dark:text-slate-600">
                        <div class="flex justify-between"><span>Jumlah</span><span class="font-bold text-slate-950 dark:text-slate-950">{{ $order->quantity }}</span></div>
                        <div class="flex justify-between"><span>Total</span><span class="font-bold text-slate-950 dark:text-slate-950">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Status pesanan</span><span class="font-bold text-slate-950 dark:text-slate-950">{{ $order->statusLabel() }}</span></div>
                    </div>

                    @if ($order->payment_status === 'pending')
                        <a href="{{ route('customer.orders.pay', $order) }}" class="mt-5 flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Lanjutkan Pembayaran
                        </a>

                        <form method="POST" action="{{ route('customer.orders.check-status', $order) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                                Cek Status Pembayaran
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('customer.products.index') }}" class="mt-3 flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">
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
            </main>
        </div>
    </div>
</x-app-layout>
