<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <a href="{{ route('petani.dashboard') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Dashboard</a>
                    <h1 class="mt-3 text-3xl font-bold text-white">Gapoktan</h1>
                    <p class="mt-2 text-sm text-emerald-50">Kelola komunitas kelompok tani, anggota, dan koordinasi agribisnis.</p>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($memberships->isEmpty())
                    <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-emerald-50 text-3xl">🌿</div>
                        <h2 class="mt-4 text-xl font-bold text-slate-950">Belum ada Gapoktan saat ini</h2>
                        <p class="mx-auto mt-2 max-w-xl text-sm text-slate-500">Anda belum tergabung dalam Gapoktan mana pun. Mulai komunitas baru dan jadilah ketua Gapoktan pertama.</p>
                        <a href="{{ route('petani.gapoktan.create') }}" class="mt-5 inline-flex rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                            Daftar Jadi Ketua Gapoktan
                        </a>
                    </section>
                @else
                    <section class="mt-6 grid gap-4 lg:grid-cols-2">
                        @foreach ($memberships as $membership)
                            <a href="{{ route('petani.gapoktan.show', $membership->gapoktan) }}" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10 transition hover:-translate-y-1 hover:border-emerald-300 dark:border-emerald-100 dark:bg-white">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-bold text-emerald-700">{{ ucfirst($membership->role) }}</p>
                                        <h2 class="mt-1 text-xl font-bold text-slate-950">{{ $membership->gapoktan->nama_gapoktan }}</h2>
                                        <p class="mt-2 text-sm text-slate-500">{{ $membership->gapoktan->desa }}, {{ $membership->gapoktan->kecamatan }}</p>
                                    </div>
                                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-2xl">🌿</div>
                                </div>
                            </a>
                        @endforeach
                    </section>
                @endif
            </main>
        </div>
    </div>
</x-app-layout>
