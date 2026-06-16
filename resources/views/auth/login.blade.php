<x-guest-layout>
    <div class="mx-auto w-full max-w-md">
        <div>
            <p class="text-sm font-bold uppercase text-emerald-700">Masuk akun</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-950">Selamat datang kembali</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Masuk untuk melanjutkan ke panel petani atau dashboard customer AgriConnect.
            </p>
        </div>

        <x-auth-session-status class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                <input
                    id="email"
                    class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                <input
                    id="password"
                    class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <label for="remember_me" class="inline-flex items-center gap-2">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded border-emerald-200 text-emerald-600 shadow-sm focus:ring-emerald-500"
                        name="remember"
                    >
                    <span class="text-sm font-semibold text-slate-600">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-bold text-emerald-700 transition hover:text-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/30" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                Masuk
            </button>

            <p class="text-center text-sm font-semibold text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-emerald-700 transition hover:text-emerald-600">Daftar sekarang</a>
            </p>
        </form>
    </div>
</x-guest-layout>
