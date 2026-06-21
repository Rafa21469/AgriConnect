<x-app-layout>
    @php
        $dashboardRoute = $user->isAdmin()
            ? url('/admin')
            : ($user->isPetani()
                ? route('petani.dashboard')
                : ($user->isCustomer() ? route('customer.dashboard') : route('dashboard')));

        $accountStatus = $user->isAdmin()
            ? 'Admin Aktif'
            : ($user->isPetani() ? 'Petani Aktif' : 'Pembeli Aktif');
    @endphp

    <div class="dash-home min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @if ($user->isPetani())
                @include('petani.gapoktan._sidebar')
            @elseif ($user->isCustomer())
                @include('customer._sidebar')
            @endif

            <main class="min-w-0 flex-1 space-y-6">
            <div class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                <a href="{{ $dashboardRoute }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Beranda</a>
                <h1 class="mt-3 text-3xl font-bold text-white">Profil Akun</h1>
                <p class="mt-2 text-sm text-emerald-50">Kelola informasi profil, keamanan akun, dan preferensi akun Anda.</p>
            </div>

            <div class="grid gap-6 xl:grid-cols-[1fr_360px]">
                <div class="p-4 sm:p-8 bg-white dark:bg-white shadow-xl shadow-emerald-900/10 border border-emerald-100 dark:border-emerald-100 sm:rounded-2xl">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white dark:bg-white shadow-xl shadow-emerald-900/10 border border-emerald-100 dark:border-emerald-100 sm:rounded-2xl">
                    <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">Ringkasan Akun</h2>
                    <div class="mt-4 grid gap-3">
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Nama</p>
                            <p class="mt-1 truncate font-bold text-slate-950 dark:text-slate-950">{{ $user->name }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Email</p>
                            <p class="mt-1 truncate font-bold text-slate-950 dark:text-slate-950">{{ $user->email }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Nomor HP</p>
                            <p class="mt-1 truncate font-bold text-slate-950 dark:text-slate-950">{{ $user->no_hp ?: 'Belum diisi' }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Status Akun</p>
                            <p class="mt-1 font-bold text-emerald-700 dark:text-emerald-700">{{ $accountStatus }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-50">
                            <p class="text-sm text-slate-500 dark:text-slate-500">Alamat</p>
                            <p class="mt-1 font-bold text-slate-950 dark:text-slate-950">{{ $user->alamat_lengkap ?: 'Alamat belum dilengkapi' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-white shadow-xl shadow-emerald-900/10 border border-emerald-100 dark:border-emerald-100 sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-white shadow-xl shadow-emerald-900/10 border border-emerald-100 dark:border-emerald-100 sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            </main>
        </div>
    </div>
</x-app-layout>
