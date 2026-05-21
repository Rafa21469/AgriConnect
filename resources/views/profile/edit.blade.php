<x-app-layout>
    @php
        $dashboardRoute = $user->isPetani()
            ? route('petani.dashboard')
            : ($user->isCustomer() ? route('customer.dashboard') : route('dashboard'));
    @endphp

    <div class="min-h-screen bg-white px-4 py-8 text-slate-900 dark:bg-white dark:text-slate-900 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                <a href="{{ $dashboardRoute }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Dashboard</a>
                <h1 class="mt-3 text-3xl font-bold text-white">Profil Akun</h1>
                <p class="mt-2 text-sm text-emerald-50">Kelola informasi profil, keamanan akun, dan preferensi akun Anda.</p>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-white shadow-xl shadow-emerald-900/10 border border-emerald-100 dark:border-emerald-100 sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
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
        </div>
    </div>
</x-app-layout>
