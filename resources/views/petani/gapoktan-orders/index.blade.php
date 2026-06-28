<x-app-layout>
    @php
        $tabs = [
            '' => 'Semua',
            \App\Models\CustomerOrder::FULFILLMENT_PENDING => 'Menunggu Diproses',
            \App\Models\CustomerOrder::FULFILLMENT_PROCESSING => 'Diproses',
            \App\Models\CustomerOrder::FULFILLMENT_SHIPPED => 'Dikirim',
            \App\Models\CustomerOrder::FULFILLMENT_COMPLETED => 'Selesai',
        ];
        $internal = \App\Models\CustomerOrder::COURIER_TYPE_INTERNAL;
        $ekspedisi = \App\Models\CustomerOrder::COURIER_TYPE_EKSPEDISI;
    @endphp

    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <div class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <p class="mt-4 text-sm font-semibold text-emerald-600">Logistik Gapoktan</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-zinc-100">Pesanan Gapoktan</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Pesanan produk yang dijual lewat gapoktan Anda. Sebagai pengurus, tugaskan kurir internal atau ekspedisi untuk mengirim.</p>
                </div>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show" x-transition.opacity.duration.300ms
                         class="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                        <button type="button" @click="show = false" class="rounded-lg px-2 py-1 text-emerald-700 transition hover:bg-emerald-100"><x-app-icon name="x.svg" class="[&>svg]:h-4 [&>svg]:w-4" /></button>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($tabs as $value => $label)
                        <a href="{{ route('petani.gapoktan-orders.index', array_filter(['status' => $value])) }}"
                           class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-bold transition {{ (string) $filter === (string) $value ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/20' : 'border border-emerald-200 text-emerald-700 hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400' }}">
                            {{ $label }}
                            @if ($value !== '' && ($counts[$value] ?? 0) > 0)
                                <span class="rounded-full px-2 text-xs {{ (string) $filter === (string) $value ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-700' }}">{{ $counts[$value] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($orders as $order)
                        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900"
                             x-data="{ type: '{{ $internal }}', open: false }">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-bold text-slate-950 dark:text-zinc-50">#{{ $order->id }} · {{ $order->product->nama_produk ?? 'Produk dihapus' }}</p>
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $order->fulfillmentBadgeClasses() }}">{{ $order->fulfillmentLabel() }}</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $order->quantity }} item · Rp {{ number_format($order->total_price, 0, ',', '.') }} · {{ $order->created_at->format('d M Y H:i') }}</p>
                                    <div class="mt-3 grid gap-1 text-sm">
                                        <p class="text-slate-700 dark:text-zinc-300"><span class="font-semibold">Pembeli:</span> {{ $order->recipient_name }} ({{ $order->customer->name ?? '-' }})</p>
                                        <p class="text-slate-700 dark:text-zinc-300"><span class="font-semibold">Alamat:</span> {{ $order->shipping_address }}</p>
                                        <p class="text-slate-700 dark:text-zinc-300"><span class="font-semibold">Petani:</span> {{ $order->seller->name ?? '-' }} · <span class="font-semibold">Gapoktan:</span> {{ $order->gapoktan->nama_gapoktan ?? '-' }}</p>
                                        <p class="text-slate-500 dark:text-zinc-400"><span class="font-semibold">Pilihan ongkir customer:</span> {{ $order->shipping_method ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            @if ($order->hasGapoktanCourier())
                                <div class="mt-4 rounded-xl border border-emerald-100 bg-emerald-50/60 p-4 dark:border-zinc-800 dark:bg-zinc-900">
                                    <p class="text-sm font-bold text-emerald-800 dark:text-emerald-400">Kurir ditugaskan</p>
                                    <p class="mt-1 text-sm text-slate-700 dark:text-zinc-300">
                                        {{ $order->gapoktanCourierTypeLabel() }} — <span class="font-semibold">{{ $order->gapoktan_courier_name }}</span>
                                        @if ($order->gapoktanCourierContact())
                                            · {{ $order->gapoktan_courier_type === $ekspedisi ? 'Resi' : 'HP' }}: {{ $order->gapoktanCourierContact() }}
                                        @endif
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400 dark:text-zinc-500">
                                        Ditugaskan oleh {{ $order->assignedBy->name ?? '-' }}@if ($order->gapoktan_assigned_at) · {{ $order->gapoktan_assigned_at->format('d M Y H:i') }}@endif
                                    </p>
                                </div>
                            @elseif (in_array($order->fulfillment_status, [\App\Models\CustomerOrder::FULFILLMENT_PENDING, \App\Models\CustomerOrder::FULFILLMENT_PROCESSING], true))
                                <div class="mt-4">
                                    <button type="button" @click="open = !open"
                                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                        <x-app-icon name="send.svg" class="[&>svg]:h-[18px] [&>svg]:w-[18px]" /> <span x-text="open ? 'Tutup' : 'Tugaskan Kurir / Ekspedisi'"></span>
                                    </button>

                                    <form method="POST" action="{{ route('petani.gapoktan-orders.assign', $order) }}" x-show="open" x-cloak x-transition class="mt-4 rounded-xl border border-emerald-100 bg-slate-50/60 p-4 dark:border-zinc-800 dark:bg-zinc-900">
                                        @csrf @method('PATCH')

                                        <div>
                                            <label class="text-sm font-bold text-slate-700 dark:text-zinc-300">Jenis Pengiriman</label>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold transition" :class="type === '{{ $internal }}' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600'">
                                                    <input type="radio" name="gapoktan_courier_type" value="{{ $internal }}" x-model="type" class="text-emerald-600 focus:ring-emerald-500">
                                                    Kurir internal
                                                </label>
                                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold transition" :class="type === '{{ $ekspedisi }}' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-600'">
                                                    <input type="radio" name="gapoktan_courier_type" value="{{ $ekspedisi }}" x-model="type" class="text-emerald-600 focus:ring-emerald-500">
                                                    Ekspedisi
                                                </label>
                                            </div>
                                            @error('gapoktan_courier_type') <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                        </div>

                                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="text-sm font-bold text-slate-700 dark:text-zinc-300" x-text="type === '{{ $ekspedisi }}' ? 'Nama Ekspedisi' : 'Nama Kurir'"></label>
                                                <input type="text" name="gapoktan_courier_name" value="{{ old('gapoktan_courier_name') }}" required
                                                       class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900"
                                                       :placeholder="type === '{{ $ekspedisi }}' ? 'Contoh: JNE / J&T / SiCepat' : 'Contoh: Budi (anggota gapoktan)'">
                                                @error('gapoktan_courier_name') <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                            </div>

                                            <div x-show="type === '{{ $internal }}'">
                                                <label class="text-sm font-bold text-slate-700 dark:text-zinc-300">No. HP Kurir</label>
                                                <input type="text" name="gapoktan_courier_phone" value="{{ old('gapoktan_courier_phone') }}"
                                                       class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900"
                                                       placeholder="08xxxxxxxxxx">
                                                @error('gapoktan_courier_phone') <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                            </div>

                                            <div x-show="type === '{{ $ekspedisi }}'" x-cloak>
                                                <label class="text-sm font-bold text-slate-700 dark:text-zinc-300">No. Resi <span class="font-normal text-slate-400">(opsional)</span></label>
                                                <input type="text" name="gapoktan_tracking_number" value="{{ old('gapoktan_tracking_number') }}"
                                                       class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-800 dark:bg-zinc-900"
                                                       placeholder="Nomor resi pengiriman">
                                                @error('gapoktan_tracking_number') <p class="mt-1 text-sm font-semibold text-red-600">{{ $message }}</p> @enderror
                                            </div>
                                        </div>

                                        <p class="mt-3 text-xs text-slate-400 dark:text-zinc-500">Menugaskan kurir akan langsung menandai pesanan sebagai <span class="font-semibold">Dikirim</span> dan memberi tahu pembeli serta petani.</p>

                                        <div class="mt-4 flex justify-end gap-2">
                                            <button type="button" @click="open = false" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-300">Batal</button>
                                            <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Tugaskan & Tandai Dikirim</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-emerald-100 bg-white px-5 py-14 text-center shadow-md dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 [&>svg]:h-8 [&>svg]:w-8"><x-app-icon name="send.svg" /></div>
                            <p class="mt-4 font-bold text-slate-950 dark:text-zinc-50">Belum ada pesanan gapoktan</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Pesanan produk yang dijual lewat gapoktan yang Anda kelola akan muncul di sini. Hanya pengurus (ketua/sekretaris/bendahara) yang dapat menugaskan kurir.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
