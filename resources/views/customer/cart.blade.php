<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Keranjang</h1>
                    <p class="mt-2 text-sm text-emerald-50">Produk yang ingin dibeli akan tampil di halaman ini.</p>
                </section>

                <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl dark:bg-emerald-50">🛒</div>
                    <h2 class="mt-4 text-xl font-bold text-slate-950 dark:text-slate-950">Keranjang masih kosong</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-500">Belum ada produk yang ditambahkan ke keranjang.</p>
                    <a href="{{ route('customer.products.index') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                        Lihat Produk
                    </a>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
