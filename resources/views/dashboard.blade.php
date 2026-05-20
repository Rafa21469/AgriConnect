<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-white leading-tight">
                    Selamat Datang, Petani!
                </h2>
                <p class="mt-1 text-sm text-white/80">
                    Kelola kebun, panen, dan pemasaran hasil pertanian Anda dalam satu dashboard agribisnis.
                </p>
            </div>
            <div class="inline-flex rounded-full bg-green-100 text-green-800 px-4 py-2 text-sm font-semibold dark:bg-green-900/20 dark:text-green-300">
                Agribisnis Petani
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#edf7f1] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[280px_1fr]">
                <aside class="sticky top-6 rounded-3xl border border-emerald-600 bg-emerald-700 p-6 shadow-xl shadow-emerald-300/30 text-white">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-white">Menu Petani</h3>
                        <p class="mt-1 text-sm text-emerald-100/80">Akses cepat ke fitur utama agribisnis Anda.</p>
                    </div>
                    <nav class="space-y-3">
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-600 px-4 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-500">Dashboard Utama</a>
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-700/90 px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-600">Data Tanaman</a>
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-700/90 px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-600">Jadwal Panen</a>
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-700/90 px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-600">Inventaris & Stok</a>
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-700/90 px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-600">Pupuk & Nutrisi</a>
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-700/90 px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-600">Pemasaran & Penjualan</a>
                        <a href="#" class="block rounded-2xl border border-emerald-500/30 bg-emerald-700/90 px-4 py-3 text-sm font-medium text-emerald-100 transition hover:bg-emerald-600">Analisis Hasil</a>
                    </nav>
                </aside>

                <section class="space-y-6">
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                        <article class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                            <p class="text-sm font-medium text-black/60">Lahan Aktif</p>
                            <p class="mt-4 text-3xl font-semibold text-black">12</p>
                            <p class="mt-2 text-sm text-black/60">Petak kebun terdaftar</p>
                        </article>
                        <article class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                            <p class="text-sm font-medium text-black/60">Total Panen</p>
                            <p class="mt-4 text-3xl font-semibold text-black">38 TON</p>
                            <p class="mt-2 text-sm text-black/60">Perkiraan hasil bulan ini</p>
                        </article>
                        <article class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                            <p class="text-sm font-medium text-black/60">Harga Pasar</p>
                            <p class="mt-4 text-3xl font-semibold text-black">Rp 9.200/kg</p>
                            <p class="mt-2 text-sm text-black/60">Rata-rata produk sayur</p>
                        </article>
                        <article class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                            <p class="text-sm font-medium text-black/60">Permintaan</p>
                            <p class="mt-4 text-3xl font-semibold text-black">87%</p>
                            <p class="mt-2 text-sm text-black/60">Tingkat permintaan pasar</p>
                        </article>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2">
                        <div class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-black">Ringkasan Panen</h3>
                                    <p class="mt-1 text-sm text-black/70">Lihat jadwal panen dan estimasi volume.</p>
                                </div>
                                <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">4 Hari lagi</span>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="rounded-2xl bg-green-50 p-4 text-sm text-black/70">
                                    <p class="font-semibold">Jagung - Blok A</p>
                                    <p class="mt-1">Panen diperkirakan tanggal 26 Mei.</p>
                                </div>
                                <div class="rounded-2xl bg-green-50 p-4 text-sm text-black/70">
                                    <p class="font-semibold">Cabai - Blok D</p>
                                    <p class="mt-1">Kebutuhan pupuk NPK segera ditinjau.</p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                            <h3 class="text-lg font-semibold text-black">Aktivitas Terkini</h3>
                            <ul class="mt-6 space-y-4 text-sm text-black/70">
                                <li class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                                    <p class="font-semibold text-black">Penyiraman otomatis</p>
                                    <p class="mt-1">Sistem irigasi menyiram Blok C hari ini pukul 07.00.</p>
                                </li>
                                <li class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                                    <p class="font-semibold text-black">Permintaan pasar</p>
                                    <p class="mt-1">Permintaan untuk sayur organik meningkat 12%.</p>
                                </li>
                                <li class="rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm">
                                    <p class="font-semibold text-black">Pengingat nutrisi</p>
                                    <p class="mt-1">Atur ulang jadwal pemupukan untuk Blok B.</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm shadow-emerald-100">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-black">Fitur Agribisnis</h3>
                                <p class="mt-1 text-sm text-black/70">Fokus pada kelola produksi, pasar dan kinerja kebun.</p>
                            </div>
                            <a href="#" class="inline-flex items-center rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700">Kelola Pertanian</a>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm">
                                <p class="text-sm font-semibold text-black">Monitoring Hama</p>
                                <p class="mt-3 text-sm text-black/70">Pantau kondisi tanaman dan risiko penyakit.</p>
                            </div>
                            <div class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm">
                                <p class="text-sm font-semibold text-black">Pelacakan Panen</p>
                                <p class="mt-3 text-sm text-black/70">Catat volume panen dan hasil kualitas.</p>
                            </div>
                            <div class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm">
                                <p class="text-sm font-semibold text-black">Inventaris</p>
                                <p class="mt-3 text-sm text-black/70">Kelola stok benih, pupuk, dan alat.</p>
                            </div>
                            <div class="rounded-3xl border border-emerald-100 bg-white p-4 shadow-sm">
                                <p class="text-sm font-semibold text-black">Pemasaran</p>
                                <p class="mt-3 text-sm text-black/70">Lihat peluang pasar lokal dan online.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
