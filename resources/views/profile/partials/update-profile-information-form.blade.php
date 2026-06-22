<section>
    <header>
        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
            Perbarui informasi profil, email, dan nomor HP akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        @php
            $cameraIconPath = resource_path('icons/camera.svg');
        @endphp
        <div x-data="{ preview: @js($user->avatarUrl()), lightboxOpen: false }">
            <x-input-label value="Foto Profil" class="text-slate-700 dark:text-slate-700" />
            <div class="mt-2 flex items-center gap-4">
                <div class="relative h-24 w-24 shrink-0">
                    <template x-if="preview">
                        <button type="button" x-on:click="lightboxOpen = true" class="block h-24 w-24 cursor-zoom-in rounded-full focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                            <img :src="preview" alt="Foto profil" class="h-24 w-24 rounded-full object-cover ring-2 ring-emerald-100">
                        </button>
                    </template>
                    <div x-show="lightboxOpen" x-cloak x-transition.opacity
                         x-on:keydown.escape.window="lightboxOpen = false"
                         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/75 p-4"
                         role="dialog" aria-modal="true" aria-label="Pratinjau foto profil">
                        <button type="button" x-on:click="lightboxOpen = false" class="absolute inset-0 h-full w-full cursor-default" aria-label="Tutup pratinjau gambar"></button>
                        <div class="relative z-10 max-h-full max-w-full">
                            <img :src="preview" alt="Foto profil" class="h-[800px] w-[800px] max-h-[92vh] max-w-[92vw] rounded-xl object-contain">
                            <button type="button" x-on:click="lightboxOpen = false" class="absolute -right-3 -top-3 grid h-10 w-10 place-items-center rounded-full bg-white text-slate-700 shadow-lg transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500" aria-label="Tutup">
                                <span class="h-5 w-5 [&>svg]:h-5 [&>svg]:w-5">{!! file_get_contents(resource_path('icons/x.svg')) !!}</span>
                            </button>
                        </div>
                    </div>
                    <template x-if="! preview">
                        <div class="grid h-24 w-24 place-items-center rounded-full bg-emerald-100 text-2xl font-bold text-emerald-700">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </div>
                    </template>

                    <label for="avatar" title="Ubah foto profil"
                           class="absolute -bottom-1 -right-1 grid h-9 w-9 cursor-pointer place-items-center rounded-full bg-emerald-600 text-white shadow-lg ring-2 ring-white transition hover:bg-emerald-500">
                        <span class="h-4 w-4 [&>svg]:h-4 [&>svg]:w-4">
                            @if (file_exists($cameraIconPath))
                                {!! file_get_contents($cameraIconPath) !!}
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                            @endif
                        </span>
                    </label>
                </div>

                <div class="min-w-0">
                    <p class="text-sm text-slate-600 dark:text-slate-600">Klik ikon kamera untuk mengganti foto.</p>
                    <p class="mt-1 text-xs text-slate-400 dark:text-slate-400">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</p>
                    <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="hidden"
                           @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); }">
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" value="Nama" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-slate-800 dark:text-slate-800">
                            Email Anda belum diverifikasi.

                        <button form="send-verification" class="underline text-sm text-emerald-700 dark:text-emerald-700 hover:text-emerald-600 dark:hover:text-emerald-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-emerald-600 dark:text-emerald-600">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="no_hp" :value="__('Nomor HP')" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="no_hp" name="no_hp" type="tel" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" :value="old('no_hp', $user->no_hp)" autocomplete="tel" placeholder="Contoh: 081234567890" />
            <x-input-error class="mt-2" :messages="$errors->get('no_hp')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="inline-flex items-center rounded-xl border border-transparent bg-emerald-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white opacity-70 shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500 hover:opacity-100 focus:bg-emerald-500 focus:opacity-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 active:bg-emerald-700">
                Simpan
            </button>

            @if (session('status') === 'profile-updated')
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
