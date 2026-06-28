<x-app-layout>
    @php
        $tabs = [
            '' => 'Semua',
            \App\Models\CustomerOrder::FULFILLMENT_PENDING => 'Menunggu Diproses',
            \App\Models\CustomerOrder::FULFILLMENT_PROCESSING => 'Diproses',
            \App\Models\CustomerOrder::FULFILLMENT_SHIPPED => 'Dikirim',
            \App\Models\CustomerOrder::FULFILLMENT_COMPLETED => 'Selesai',
        ];
    @endphp

    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5" x-data="{ open: false, action: null, label: '' }">
                <div class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-emerald-600">Pesanan Masuk</p>
                            <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-zinc-100">Kelola Pesanan</h1>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Pesanan yang sudah dibayar pembeli. Proses lalu tandai dikirim.</p>
                        </div>
                        <div class="flex shrink-0 flex-wrap gap-2">
                            <button type="button"
                                    @click="action = '{{ route('petani.sales.export.csv') }}'; label = 'CSV'; open = true"
                                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">{!! file_get_contents(resource_path('icons/sheet.svg')) !!}</span>
                                Ekspor CSV
                            </button>
                            <button type="button"
                                    @click="action = '{{ route('petani.sales.export.pdf') }}'; label = 'PDF'; open = true"
                                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                                <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">{!! file_get_contents(resource_path('icons/file-text.svg')) !!}</span>
                                Ekspor PDF
                            </button>
                        </div>
                    </div>
                </div>

                @if (session('success'))
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 3000)"
                        x-show="show"
                        x-transition.opacity.duration.300ms
                        class="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800"
                    >
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100"><x-app-icon name="x.svg" class="[&>svg]:h-4 [&>svg]:w-4" /></button>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($tabs as $value => $label)
                        <a href="{{ route('petani.orders.index', array_filter(['status' => $value])) }}"
                           class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-bold transition {{ (string) $filter === (string) $value ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'border border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                            {{ $label }}
                            @if ($value !== '' && ($counts[$value] ?? 0) > 0)
                                <span class="rounded-full bg-white/20 px-2 text-xs {{ (string) $filter === (string) $value ? 'text-white' : 'bg-emerald-100 text-emerald-700' }}">{{ $counts[$value] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-emerald-100">
                            <thead class="bg-emerald-50">
                                <tr>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Pesanan</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Pembeli</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Total</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Status</th>
                                    <th class="px-5 py-4 text-right text-xs font-bold uppercase text-emerald-800">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-100">
                                @forelse ($orders as $order)
                                    <tr class="transition hover:bg-emerald-50/60">
                                        <td class="px-5 py-4">
                                            <p class="font-bold text-slate-950">#{{ $order->id }} · {{ $order->product->nama_produk ?? 'Produk dihapus' }}</p>
                                            <p class="text-sm text-slate-500">{{ $order->quantity }} item · {{ $order->created_at->format('d M Y H:i') }}</p>
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="font-bold text-slate-800">{{ $order->recipient_name }}</p>
                                            <p class="text-sm text-slate-500">{{ $order->customer->name ?? '-' }}</p>
                                        </td>
                                        <td class="px-5 py-4 font-bold text-slate-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $order->fulfillmentBadgeClasses() }}">{{ $order->fulfillmentLabel() }}</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('petani.orders.show', $order) }}" class="rounded-lg border border-emerald-200 px-3 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Detail</a>
                                                @if ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_PENDING)
                                                    <form method="POST" action="{{ route('petani.orders.process', $order) }}">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="rounded-lg bg-amber-500 px-3 py-2 text-sm font-bold text-white transition hover:bg-amber-400">Proses</button>
                                                    </form>
                                                @elseif ($order->fulfillment_status === \App\Models\CustomerOrder::FULFILLMENT_PROCESSING)
                                                    <form method="POST" action="{{ route('petani.orders.ship', $order) }}">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Tandai Dikirim</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-14 text-center">
                                            <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 [&>svg]:h-8 [&>svg]:w-8"><x-app-icon name="package.svg" /></div>
                                            <p class="mt-4 font-bold text-slate-950">Belum ada pesanan</p>
                                            <p class="mt-1 text-sm text-slate-500">Pesanan yang sudah dibayar pembeli akan muncul di sini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>

                <div x-show="open" x-cloak x-transition.opacity
                     @keydown.escape.window="open = false"
                     @click.self="open = false"
                     class="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" style="display: none;">
                    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
                        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 [&>svg]:h-7 [&>svg]:w-7"><x-app-icon name="send.svg" /></div>
                        <h3 class="mt-4 text-center text-lg font-bold text-slate-950">Ekspor Data Penjualan</h3>
                        <p class="mt-2 text-center text-sm text-slate-500">Apakah Anda ingin mengekspor data ke <span class="font-bold text-emerald-700" x-text="label"></span>?</p>
                        <div class="mt-6 flex gap-3">
                            <button type="button" @click="open = false" class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50">Batal</button>
                            <a :href="action" @click="open = false" class="flex-1 rounded-xl bg-emerald-600 px-4 py-2.5 text-center text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Ya, ekspor</a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
