<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Gapoktan</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Kelola komunitas kelompok tani, anggota, dan koordinasi agribisnis.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($memberships->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-emerald-700">
                            <span class="h-8 w-8 [&>svg]:h-8 [&>svg]:w-8">{!! file_get_contents(resource_path('icons/users.svg')) !!}</span>
                        </div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950">Belum tergabung Gapoktan</h2>
                        <p class="mx-auto mt-2 max-w-xl text-sm text-slate-500">Pilih Gapoktan yang tersedia untuk bergabung sebagai anggota, atau mulai komunitas baru sebagai ketua.</p>
                        <a href="{{ route('petani.gapoktan.create') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Daftar Jadi Ketua Gapoktan
                        </a>
                    </section>
                @else
                    <section class="mt-6 grid gap-4 lg:grid-cols-2">
                        @foreach ($memberships as $membership)
                            <a href="{{ route('petani.gapoktan.show', $membership->gapoktan) }}" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 transition hover:-translate-y-1 hover:border-emerald-300 dark:border-zinc-800 dark:bg-zinc-900">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-bold text-emerald-700">{{ ucfirst($membership->role) }}</p>
                                        <h2 class="mt-1 text-xl font-bold text-slate-950">{{ $membership->gapoktan->nama_gapoktan }}</h2>
                                        <p class="mt-2 text-sm text-slate-500">{{ $membership->gapoktan->desa }}, {{ $membership->gapoktan->kecamatan }}</p>
                                    </div>
                                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-700">
                                        <span class="h-6 w-6 [&>svg]:h-6 [&>svg]:w-6">{!! file_get_contents(resource_path('icons/users.svg')) !!}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </section>
                @endif

                @if ($pendingRequests->isNotEmpty())
                    <section class="mt-6">
                        <h2 class="text-xl font-bold text-slate-950">Permintaan Bergabung Saya</h2>
                        <div class="mt-4 grid gap-4 lg:grid-cols-2">
                            @foreach ($pendingRequests as $request)
                                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                                    <p class="text-sm font-bold text-amber-700">Menunggu persetujuan ketua</p>
                                    <h3 class="mt-1 text-xl font-bold text-slate-950">{{ $request->gapoktan->nama_gapoktan }}</h3>
                                    <p class="mt-2 text-sm text-slate-500">{{ $request->gapoktan->desa }}, {{ $request->gapoktan->kecamatan }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="mt-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-slate-950">Gapoktan Tersedia</h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Hanya menampilkan gapoktan yang lokasinya sesuai dengan lokasi Anda
                                @if (! $locationIncomplete)
                                    (<span class="font-semibold text-emerald-700">Kec. {{ auth()->user()->kecamatan }}, {{ auth()->user()->kabupaten_kota }}, {{ auth()->user()->provinsi }}</span>).
                                @else
                                    .
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('petani.gapoktan.create') }}" class="inline-flex justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                            Buat Gapoktan Baru
                        </a>
                    </div>

                    @if ($availableGapoktans->isEmpty())
                        <div class="mt-5 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 text-center">
                            <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-white text-emerald-700 shadow-sm">
                                <span class="h-7 w-7 [&>svg]:h-7 [&>svg]:w-7">{!! file_get_contents(resource_path('icons/users.svg')) !!}</span>
                            </div>
                            @if ($locationIncomplete)
                                <h3 class="mt-4 font-bold text-slate-950">Lengkapi lokasi profil Anda</h3>
                                <p class="mt-1 text-sm text-slate-500">Isi provinsi dan kabupaten/kota di profil agar kami bisa menampilkan gapoktan di wilayah Anda.</p>
                                <a href="{{ route('profile.edit') }}" class="mt-4 inline-flex justify-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-emerald-500">Lengkapi Profil</a>
                            @else
                                <h3 class="mt-4 font-bold text-slate-950">Belum ada Gapoktan di wilayah Anda</h3>
                                <p class="mt-1 text-sm text-slate-500">Belum ada gapoktan di Kec. {{ auth()->user()->kecamatan }}, {{ auth()->user()->kabupaten_kota }}, {{ auth()->user()->provinsi }} yang bisa diikuti. Anda bisa membuat gapoktan baru.</p>
                            @endif
                        </div>
                    @else
                        <div class="mt-5 grid gap-4 lg:grid-cols-2">
                            @foreach ($availableGapoktans as $gapoktan)
                                <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 transition hover:-translate-y-1 hover:border-emerald-300 dark:border-zinc-800 dark:bg-zinc-900">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-sm font-bold text-emerald-700">{{ $gapoktan->members_count }} anggota</p>
                                            <h3 class="mt-1 text-xl font-bold text-slate-950">{{ $gapoktan->nama_gapoktan }}</h3>
                                            <p class="mt-2 text-sm text-slate-500">{{ $gapoktan->desa }}, {{ $gapoktan->kecamatan }}</p>
                                            <p class="mt-2 text-sm text-slate-500">Ketua: {{ $gapoktan->ketua?->name ?? 'Belum ada ketua' }}</p>
                                        </div>
                                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-700">
                                        <span class="h-6 w-6 [&>svg]:h-6 [&>svg]:w-6">{!! file_get_contents(resource_path('icons/users.svg')) !!}</span>
                                    </div>
                                    </div>

                                    <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-500">
                                        {{ $gapoktan->deskripsi ?: 'Gapoktan ini belum memiliki deskripsi.' }}
                                    </p>

                                    <form method="POST" action="{{ route('petani.gapoktan.join', $gapoktan) }}" class="mt-5">
                                        @csrf
                                        <button type="submit" class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                            Daftar ke Gapoktan
                                        </button>
                                    </form>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
