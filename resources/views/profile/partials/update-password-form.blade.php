<section>
    <header>
        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">
            Perbarui Kata Sandi
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
            Pastikan akun Anda memakai kata sandi yang kuat dan aman.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Kata Sandi Saat Ini" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="Kata Sandi Baru" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="Konfirmasi Kata Sandi" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex items-center rounded-xl border border-transparent bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white opacity-70 shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500 hover:opacity-100 focus:bg-emerald-500 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 active:bg-emerald-700">
                Simpan
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-emerald-700 dark:text-emerald-700"
                >Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
