<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">
            Hapus Akun
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
            Setelah akun dihapus, seluruh data dan sumber daya terkait akan dihapus secara permanen.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus Akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">
                Apakah Anda yakin ingin menghapus akun?
            </h2>

            <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
                Setelah akun dihapus, semua data akan hilang secara permanen. Masukkan kata sandi untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="Kata Sandi" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500"
                    placeholder="Kata Sandi"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')" class="rounded-xl border-emerald-200 bg-white text-emerald-700 hover:bg-emerald-50 focus:ring-emerald-500 dark:border-emerald-200 dark:bg-white dark:text-emerald-700 dark:hover:bg-emerald-50">
                    Batal
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    Hapus Akun
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
