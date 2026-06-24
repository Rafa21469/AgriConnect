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

    <div class="dash-home min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @if ($user->isPetani())
                @include('petani.gapoktan._sidebar')
            @elseif ($user->isCustomer())
                @include('customer._sidebar')
            @endif

            <main class="min-w-0 flex-1 space-y-6 lg:px-8 lg:py-5">
            <div class="border-b border-slate-100 pb-5 dark:border-slate-100">
                <a href="{{ $dashboardRoute }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-slate-500">← Kembali ke Beranda</a>
                <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-slate-900">Profil Akun</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Kelola informasi profil, keamanan akun, dan preferensi akun Anda.</p>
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
