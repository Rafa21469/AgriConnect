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
        x-data="{ showProductImage: false }"
        x-on:keydown.escape.window="showProductImage = false"
        class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900"
    >
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.products.index') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Produk</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Checkout</h1>
                    <p class="mt-2 text-sm text-emerald-50">Periksa produk, jumlah pembelian, dan data pengiriman sebelum membuat pesanan.</p>
                </section>

                @if (session('status'))
                    <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-bold text-emerald-800 shadow-sm shadow-emerald-900/5 dark:border-emerald-200 dark:bg-emerald-50 dark:text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <section class="mt-6 grid gap-5 xl:grid-cols-[1fr_380px]">
                    <div class="space-y-5">
                        <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                            <div class="grid gap-4 p-5 md:grid-cols-[120px_1fr]">
                                <div class="aspect-square w-28 overflow-hidden rounded-xl bg-emerald-50 dark:bg-emerald-50 sm:w-32">
                                    @if ($product->gambar)
                                        <button type="button" x-on:click="showProductImage = true" class="group relative block h-full w-full focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
                                            <span class="absolute inset-0 bg-black/0 transition group-hover:bg-black/10"></span>
                                        </button>
                                    @else
                                        <div class="grid h-full w-full place-items-center text-5xl">🥬</div>
                                    @endif
                                </div>
                                <div class="space-y-5">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 dark:bg-emerald-50 dark:text-emerald-700">{{ $product->salesChannelLabel() }}</span>
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 dark:bg-slate-100 dark:text-slate-600">{{ $product->stok }} stok tersedia</span>
                                        </div>
                                        <h2 class="mt-3 text-2xl font-bold text-slate-950 dark:text-slate-950">{{ $product->nama_produk }}</h2>
                                        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-500">{{ $product->deskripsi ?: 'Tidak ada deskripsi produk.' }}</p>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                            <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-500">Harga Satuan</p>
                                            <p class="mt-1 text-2xl font-bold text-emerald-700 dark:text-emerald-700">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                                            <p class="text-xs font-bold uppercase text-slate-500 dark:text-slate-500">Penjual</p>
                                            <p class="mt-1 text-base font-bold text-slate-950 dark:text-slate-950">{{ $sellerName ?: 'Petani AgriConnect' }}</p>
                                            @if ($product->gapoktan)
                                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Produk Gapoktan</p>
                                            @else
                                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Produk petani mandiri</p>
                                            @endif
                                        </div>
                                    </div>

                                    <form method="GET" action="{{ route('customer.products.checkout', $product) }}" class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 dark:border-emerald-100 dark:bg-emerald-50/70">
                                        <label for="jumlah" class="block text-sm font-bold text-slate-950 dark:text-slate-950">Jumlah Pembelian</label>
                                        <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                                            <input
                                                id="jumlah"
                                                name="jumlah"
                                                type="number"
                                                min="1"
                                                max="{{ $product->stok }}"
                                                value="{{ $quantity }}"
                                                class="w-full rounded-xl border-emerald-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-200 dark:bg-white dark:text-slate-950 sm:max-w-40"
                                            >
                                            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                                Perbarui Total
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <form id="checkout-form" method="POST" action="{{ route('customer.products.checkout.confirm', $product) }}" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                            @csrf
                            <input type="hidden" name="jumlah" value="{{ $quantity }}">

                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h2 class="text-xl font-bold text-slate-950 dark:text-slate-950">Data Penerima</h2>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Lengkapi kontak dan alamat tujuan pengiriman.</p>
                                </div>
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700 dark:bg-amber-50 dark:text-amber-700">Draft checkout</span>
                            </div>

                            <div class="mt-5 grid gap-4 md:grid-cols-2">
                                <div>
                                    <label for="nama_penerima" class="text-sm font-bold text-slate-700 dark:text-slate-700">Nama Penerima</label>
                                    <input id="nama_penerima" name="nama_penerima" type="text" value="{{ old('nama_penerima', $user->name) }}" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-200 dark:bg-white dark:text-slate-950">
                                    @error('nama_penerima')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="no_hp" class="text-sm font-bold text-slate-700 dark:text-slate-700">Nomor HP</label>
                                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Masukkan nomor HP" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-200 dark:bg-white dark:text-slate-950">
                                    @error('no_hp')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="alamat_pengiriman" class="text-sm font-bold text-slate-700 dark:text-slate-700">Alamat Pengiriman</label>
                                    <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="4" placeholder="Masukkan alamat lengkap" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-200 dark:bg-white dark:text-slate-950">{{ old('alamat_pengiriman', $defaultAddress) }}</textarea>
                                    @error('alamat_pengiriman')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="metode_pengiriman" class="text-sm font-bold text-slate-700 dark:text-slate-700">Metode Pengiriman</label>
                                    <select id="metode_pengiriman" name="metode_pengiriman" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-200 dark:bg-white dark:text-slate-950">
                                        @foreach (['Diantar penjual', 'Ambil di lokasi penjual', 'Kurir lokal'] as $shippingMethod)
                                            <option @selected(old('metode_pengiriman', 'Diantar penjual') === $shippingMethod)>{{ $shippingMethod }}</option>
                                        @endforeach
                                    </select>
                                    @error('metode_pengiriman')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="metode_pembayaran" class="text-sm font-bold text-slate-700 dark:text-slate-700">Metode Pembayaran</label>
                                    <select id="metode_pembayaran" name="metode_pembayaran" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-200 dark:bg-white dark:text-slate-950">
                                        @foreach (['Bayar di tempat', 'Transfer bank', 'E-wallet'] as $paymentMethod)
                                            <option @selected(old('metode_pembayaran', 'Bayar di tempat') === $paymentMethod)>{{ $paymentMethod }}</option>
                                        @endforeach
                                    </select>
                                    @error('metode_pembayaran')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="catatan" class="text-sm font-bold text-slate-700 dark:text-slate-700">Catatan untuk Penjual</label>
                                    <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: dikirim pagi hari atau pilih produk yang matang" class="mt-2 w-full rounded-xl border-slate-200 bg-white text-slate-950 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-200 dark:bg-white dark:text-slate-950">{{ old('catatan') }}</textarea>
                                    @error('catatan')
                                        <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>

                    <aside class="xl:sticky xl:top-5 xl:self-start">
                        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                            <h2 class="text-xl font-bold text-slate-950 dark:text-slate-950">Ringkasan Pesanan</h2>
                            <div class="mt-5 space-y-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-bold text-slate-950 dark:text-slate-950">{{ $product->nama_produk }}</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">{{ $quantity }} x Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                    </div>
                                    <p class="shrink-0 font-bold text-slate-950 dark:text-slate-950">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                                </div>

                                <div class="border-t border-slate-100 pt-4 dark:border-slate-100">
                                    <div class="flex justify-between text-sm text-slate-500 dark:text-slate-500">
                                        <span>Subtotal</span>
                                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="mt-3 flex justify-between text-sm text-slate-500 dark:text-slate-500">
                                        <span>Biaya layanan ({{ (int) round(\App\Models\CustomerOrder::ADMIN_FEE_RATE * 100) }}%)</span>
                                        <span>Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between rounded-2xl bg-emerald-50 p-4 dark:bg-emerald-50">
                                    <span class="font-bold text-slate-950 dark:text-slate-950">Total</span>
                                    <span class="text-2xl font-bold text-emerald-700 dark:text-emerald-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>

                                <button type="submit" form="checkout-form" class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                    Konfirmasi Pesanan
                                </button>

                                <a href="{{ route('customer.products.index') }}" class="flex w-full items-center justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-emerald-200 dark:text-emerald-700 dark:hover:bg-emerald-50">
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

                <div class="relative z-10 w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl shadow-slate-950/40 dark:bg-white">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-4 py-3 dark:border-slate-100">
                        <p class="truncate font-bold text-slate-950 dark:text-slate-950">{{ $product->nama_produk }}</p>
                        <button type="button" x-on:click="showProductImage = false" class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-slate-100 text-xl font-bold leading-none text-slate-700 transition hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:bg-slate-100 dark:text-slate-700 dark:hover:bg-slate-200" aria-label="Tutup">
                            x
                        </button>
                    </div>
                    <div class="bg-slate-50 p-4 dark:bg-slate-50">
                        <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="mx-auto max-h-[75vh] w-auto max-w-full rounded-xl object-contain">
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
