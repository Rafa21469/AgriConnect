<x-app-layout>
    @php
        $addressParts = array_filter([
            $user->alamat_lengkap,
            $user->desa_kelurahan,
            $user->kecamatan,
            $user->kabupaten_kota,
            $user->provinsi,
            $user->kode_pos,
        ]);
        $defaultAddress = implode(', ', $addressParts);
        $sellerName = $product->gapoktan?->nama_gapoktan ?: $product->user?->name;
    @endphp

    <div
        x-data="{
            showProductImage: false,
            shippingOptions: {{ Js::from($shippingOptions) }},
            selectedShipping: '{{ $shippingOptions[0]['code'] ?? '' }}',
            subtotal: {{ (int) round($subtotal) }},
            serviceFee: {{ (int) round($serviceFee) }},
            get shippingCost() {
                const option = this.shippingOptions.find((o) => o.code === this.selectedShipping);
                return option ? option.cost : 0;
            },
            get grandTotal() {
                return this.subtotal + this.serviceFee + this.shippingCost;
            },
            formatRupiah(value) {
                return 'Rp ' + Number(value).toLocaleString('id-ID');
            },
        }"
        x-on:keydown.escape.window="showProductImage = false"
        class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100"
    >
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('customer.products.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Produk</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Checkout</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Periksa produk, jumlah pembelian, dan data pengiriman sebelum membuat pesanan.</p>
                </section>

                @if (session('status'))
                    <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800 shadow-sm shadow-emerald-900/5 dark:border-zinc-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                <section class="mt-6 grid gap-5 xl:grid-cols-[1fr_380px]">
                    <div class="space-y-5">
                        <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="grid gap-4 p-5 md:grid-cols-[120px_1fr]">
                                <div class="aspect-square w-28 overflow-hidden rounded-xl bg-emerald-50 dark:bg-emerald-500/10 sm:w-32">
                                    @if ($product->gambar)
                                        <button type="button" x-on:click="showProductImage = true" class="group relative block h-full w-full focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                            <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
                                            <span class="absolute inset-0 bg-black/0 transition group-hover:bg-black/10"></span>
                                        </button>
                                    @else
                                        <x-product-placeholder icon-class="h-2/5 w-2/5" />
                                    @endif
                                </div>
                                <div class="space-y-5">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">{{ $product->salesChannelLabel() }}</span>
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-zinc-800 dark:text-zinc-400">{{ $product->stok }} stok tersedia</span>
                                        </div>
                                        <h2 class="mt-3 text-2xl font-bold text-slate-950 dark:text-zinc-50">{{ $product->nama_produk }}</h2>
                                        @if ($product->reviews_count > 0)
                                            <div class="mt-2 flex items-center gap-1 text-sm font-bold text-slate-700 dark:text-zinc-300">
                                                <span class="h-4 w-4 text-amber-500 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-current">
                                                    {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                                </span>
                                                {{ number_format($product->reviews_avg_rating, 1) }}
                                                <span class="font-semibold text-slate-400">· {{ $product->reviews_count }} ulasan</span>
                                            </div>
                                        @endif
                                        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-zinc-400">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-zinc-400">Harga Satuan</p>
                                            <p class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-500">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-zinc-800">
                                            <p class="text-xs font-semibold uppercase text-slate-500 dark:text-zinc-400">Penjual</p>
                                            <p class="mt-1 text-base font-bold text-slate-950 dark:text-zinc-50">{{ $sellerName ?: 'Petani AgriConnect' }}</p>
                                            @if ($product->gapoktan)
                                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk Gapoktan</p>
                                            @else
                                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk petani mandiri</p>
                                            @endif
                                        </div>
                                    </div>

                                    <form method="GET" action="{{ route('customer.products.checkout', $product) }}" class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 dark:border-zinc-800 dark:bg-emerald-500/10">
                                        <label for="jumlah" class="block text-sm font-bold text-slate-950 dark:text-zinc-50">Jumlah Pembelian</label>
                                        <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                                            <input
                                                id="jumlah"
                                                name="jumlah"
                                                type="number"
                                                min="1"
                                                max="{{ $product->stok }}"
                                                value="{{ $quantity }}"
                                                class="w-full rounded-xl border-emerald-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50 sm:max-w-40"
                                            >
                                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                                Perbarui Total
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @if ($product->reviews_count > 0)
                            <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h2 class="text-xl font-bold text-slate-950 dark:text-zinc-50">Ulasan Pembeli</h2>
                                    <div class="flex items-center gap-1 text-sm font-bold text-slate-700 dark:text-zinc-300">
                                        <span class="h-4 w-4 text-amber-500 [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-current">
                                            {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                        </span>
                                        {{ number_format($product->reviews_avg_rating, 1) }}
                                        <span class="font-semibold text-slate-400">dari {{ $product->reviews_count }} ulasan</span>
                                    </div>
                                </div>

                                <div class="mt-4 space-y-4">
                                    @foreach ($product->reviews->sortByDesc('created_at')->take(10) as $review)
                                        <div class="border-t border-slate-100 pt-4 first:border-t-0 first:pt-0 dark:border-zinc-800">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="font-bold text-slate-950 dark:text-zinc-50">{{ $review->customer->name ?? 'Pembeli' }}</p>
                                                <div class="flex items-center gap-0.5">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span class="h-4 w-4 {{ $i <= $review->rating ? 'text-amber-500 [&>svg]:fill-current' : 'text-slate-300' }} [&>svg]:h-4 [&>svg]:w-4">
                                                            {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                                        </span>
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="mt-1 text-xs text-slate-400">{{ $review->created_at->format('d M Y') }}</p>
                                            @if ($review->comment)
                                                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-zinc-400">{{ $review->comment }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <form id="checkout-form" method="POST" action="{{ route('customer.products.checkout.confirm', $product) }}" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                            @csrf
                            <input type="hidden" name="jumlah" value="{{ $quantity }}">

                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h2 class="text-xl font-bold text-slate-950 dark:text-zinc-50">Data Penerima</h2>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Lengkapi kontak dan alamat tujuan pengiriman.</p>
                                </div>
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">Draft checkout</span>
                            </div>

                            <div class="mt-5 grid gap-4 md:grid-cols-2">
                                <div>
                                    <label for="nama_penerima" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Nama Penerima</label>
                                    <input id="nama_penerima" name="nama_penerima" type="text" value="{{ old('nama_penerima', $user->name) }}" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50">
                                    @error('nama_penerima')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="no_hp" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Nomor HP</label>
                                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Masukkan nomor HP" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50">
                                    @error('no_hp')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="alamat_pengiriman" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Alamat Pengiriman</label>
                                    <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="4" placeholder="Masukkan alamat lengkap" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50">{{ old('alamat_pengiriman', $defaultAddress) }}</textarea>
                                    @error('alamat_pengiriman')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <label class="text-sm font-bold text-slate-700 dark:text-zinc-300">Kurir Pengiriman</label>
                                        <span class="text-xs font-semibold text-slate-500 dark:text-zinc-400">Berat total: {{ number_format(max(1, ceil($totalWeight / 1000)), 0, ',', '.') }} kg</span>
                                    </div>
                                    <input type="hidden" name="kurir" :value="selectedShipping">
                                    <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                        <template x-for="option in shippingOptions" :key="option.code">
                                            <label
                                                class="flex cursor-pointer items-start justify-between gap-3 rounded-xl border bg-white p-3 shadow-sm transition dark:bg-zinc-900"
                                                :class="selectedShipping === option.code ? 'border-emerald-500 ring-1 ring-emerald-500' : 'border-slate-200 dark:border-zinc-700 hover:border-emerald-300'"
                                            >
                                                <div class="flex items-start gap-2">
                                                    <input type="radio" name="kurir_pick" :value="option.code" x-model="selectedShipping" class="mt-1 text-emerald-600 focus:ring-emerald-500">
                                                    <div>
                                                        <p class="text-sm font-bold text-slate-950 dark:text-zinc-50" x-text="option.label"></p>
                                                        <p class="text-xs text-slate-500 dark:text-zinc-400" x-text="'Estimasi ' + option.etd"></p>
                                                    </div>
                                                </div>
                                                <span class="shrink-0 text-sm font-bold text-emerald-700 dark:text-emerald-400" x-text="formatRupiah(option.cost)"></span>
                                            </label>
                                        </template>
                                    </div>
                                    @error('kurir')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="metode_pembayaran" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Metode Pembayaran</label>
                                    <select id="metode_pembayaran" name="metode_pembayaran" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50">
                                        @foreach (['Bayar di tempat', 'Transfer bank', 'E-wallet'] as $paymentMethod)
                                            <option @selected(old('metode_pembayaran', 'Bayar di tempat') === $paymentMethod)>{{ $paymentMethod }}</option>
                                        @endforeach
                                    </select>
                                    @error('metode_pembayaran')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="catatan" class="text-sm font-bold text-slate-700 dark:text-zinc-300">Catatan untuk Penjual</label>
                                    <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: dikirim pagi hari atau pilih produk yang matang" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-50">{{ old('catatan') }}</textarea>
                                    @error('catatan')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>

                    <aside class="xl:sticky xl:top-5 xl:self-start">
                        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                            <h2 class="text-xl font-bold text-slate-950 dark:text-zinc-50">Ringkasan Pesanan</h2>
                            <div class="mt-5 space-y-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-bold text-slate-950 dark:text-zinc-50">{{ $product->nama_produk }}</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $quantity }} x Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                    </div>
                                    <p class="shrink-0 font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                                </div>

                                <div class="border-t border-slate-100 pt-4 dark:border-zinc-800">
                                    <div class="flex justify-between text-sm text-slate-500 dark:text-zinc-400">
                                        <span>Subtotal</span>
                                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="mt-3 flex justify-between text-sm text-slate-500 dark:text-zinc-400">
                                        <span>Biaya layanan ({{ (int) round(\App\Models\CustomerOrder::ADMIN_FEE_RATE * 100) }}%)</span>
                                        <span>Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="mt-3 flex justify-between text-sm text-slate-500 dark:text-zinc-400">
                                        <span>Ongkos kirim</span>
                                        <span x-text="formatRupiah(shippingCost)"></span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-500/10">
                                    <span class="font-bold text-slate-950 dark:text-zinc-50">Total</span>
                                    <span class="text-2xl font-bold text-emerald-700 dark:text-emerald-400" x-text="formatRupiah(grandTotal)"></span>
                                </div>

                                <button type="submit" form="checkout-form" class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                    Konfirmasi Pesanan
                                </button>

                                <a href="{{ route('customer.products.index') }}" class="flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-emerald-50">
                                    Lanjut Belanja
                                </a>
                            </div>
                        </div>
                    </aside>
                </section>
            </main>
        </div>

        @if ($product->gambar)
            <div
                x-show="showProductImage"
                x-transition.opacity
                style="display: none;"
                class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/75 p-4"
                role="dialog"
                aria-modal="true"
                aria-label="Pratinjau gambar {{ $product->nama_produk }}"
            >
                <button type="button" x-on:click="showProductImage = false" class="absolute inset-0 h-full w-full cursor-default" aria-label="Tutup pratinjau gambar"></button>

                <div class="relative z-10 max-h-full max-w-full">
                    <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="h-[800px] w-[800px] max-h-[92vh] max-w-[92vw] rounded-xl object-contain">
                    <button type="button" x-on:click="showProductImage = false" class="absolute -right-3 -top-3 grid h-10 w-10 place-items-center rounded-full bg-white text-slate-700 shadow-lg transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" aria-label="Tutup">
                        <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">{!! file_get_contents(resource_path('icons/x.svg')) !!}</span>
                    </button>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
