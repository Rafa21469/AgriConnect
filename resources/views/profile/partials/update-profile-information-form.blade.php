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

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <x-input-label for="provinsi" value="Provinsi" class="text-slate-700 dark:text-slate-700" />
                <select id="provinsi" name="provinsi" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">Pilih provinsi</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('provinsi')" />
            </div>

            <div>
                <x-input-label for="kabupaten_kota" value="Kabupaten / Kota" class="text-slate-700 dark:text-slate-700" />
                <select id="kabupaten_kota" name="kabupaten_kota" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">Pilih kabupaten/kota</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('kabupaten_kota')" />
            </div>

            <div>
                <x-input-label for="kecamatan" value="Kecamatan" class="text-slate-700 dark:text-slate-700" />
                <select id="kecamatan" name="kecamatan" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">Pilih kecamatan</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('kecamatan')" />
            </div>

            <div>
                <x-input-label for="desa_kelurahan" value="Desa / Kelurahan" class="text-slate-700 dark:text-slate-700" />
                <select id="desa_kelurahan" name="desa_kelurahan" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">Pilih desa/kelurahan</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('desa_kelurahan')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="alamat_lengkap" value="Alamat Lengkap" class="text-slate-700 dark:text-slate-700" />
                <textarea id="alamat_lengkap" name="alamat_lengkap" class="mt-1 block min-h-24 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" autocomplete="street-address" placeholder="Tulis alamat lengkap">{{ old('alamat_lengkap', $user->alamat_lengkap) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('alamat_lengkap')" />
            </div>

            <div>
                <x-input-label for="kode_pos" value="Kode Pos" class="text-slate-700 dark:text-slate-700" />
                <x-text-input id="kode_pos" name="kode_pos" type="text" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500" :value="old('kode_pos', $user->kode_pos)" autocomplete="postal-code" placeholder="Kode pos" />
                <x-input-error class="mt-2" :messages="$errors->get('kode_pos')" />
            </div>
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

    <script>
        // Cascading wilayah Indonesia (provinsi -> kab/kota -> kecamatan -> desa),
        // sama seperti form register, lewat proxy WilayahController.
        (function () {
            const provinceSelect = document.getElementById('provinsi');
            const citySelect = document.getElementById('kabupaten_kota');
            const districtSelect = document.getElementById('kecamatan');
            const villageSelect = document.getElementById('desa_kelurahan');

            const currentProvince = @json(old('provinsi', $user->provinsi));
            const currentCity = @json(old('kabupaten_kota', $user->kabupaten_kota));
            const currentDistrict = @json(old('kecamatan', $user->kecamatan));
            const currentVillage = @json(old('desa_kelurahan', $user->desa_kelurahan));

            function placeholderFor(select) {
                if (select === provinceSelect) return 'Pilih provinsi';
                if (select === citySelect) return 'Pilih kabupaten/kota';
                if (select === districtSelect) return 'Pilih kecamatan';
                return 'Pilih desa/kelurahan';
            }

            function populateSelect(select, items, selectedName) {
                select.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = placeholderFor(select);
                select.appendChild(placeholder);

                items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.name;
                    option.dataset.id = item.id;
                    option.textContent = item.name;
                    if (item.name === selectedName) {
                        option.selected = true;
                    }
                    select.appendChild(option);
                });
            }

            async function fetchJson(url) {
                try {
                    const response = await fetch(url, { headers: { Accept: 'application/json' } });
                    if (!response.ok) return [];
                    return await response.json();
                } catch (e) {
                    return [];
                }
            }

            function selectedIdOf(select) {
                const option = select.options[select.selectedIndex];
                return option ? option.dataset.id : undefined;
            }

            async function loadProvinces() {
                const provinces = await fetchJson('{{ route('wilayah.provinces') }}');
                populateSelect(provinceSelect, provinces, currentProvince);
            }

            async function loadCities() {
                const provinceId = selectedIdOf(provinceSelect);
                const cities = provinceId ? await fetchJson(`/wilayah/regencies/${provinceId}`) : [];
                populateSelect(citySelect, cities, provinceSelect.value === currentProvince ? currentCity : null);
            }

            async function loadDistricts() {
                const cityId = selectedIdOf(citySelect);
                const districts = cityId ? await fetchJson(`/wilayah/districts/${cityId}`) : [];
                populateSelect(districtSelect, districts, provinceSelect.value === currentProvince && citySelect.value === currentCity ? currentDistrict : null);
            }

            async function loadVillages() {
                const districtId = selectedIdOf(districtSelect);
                const villages = districtId ? await fetchJson(`/wilayah/villages/${districtId}`) : [];
                populateSelect(villageSelect, villages, provinceSelect.value === currentProvince && citySelect.value === currentCity && districtSelect.value === currentDistrict ? currentVillage : null);
            }

            provinceSelect.addEventListener('change', async () => {
                await loadCities();
                await loadDistricts();
                await loadVillages();
            });

            citySelect.addEventListener('change', async () => {
                await loadDistricts();
                await loadVillages();
            });

            districtSelect.addEventListener('change', async () => {
                await loadVillages();
            });

            document.addEventListener('DOMContentLoaded', async () => {
                await loadProvinces();
                await loadCities();
                await loadDistricts();
                await loadVillages();
            });
        })();
    </script>
</section>
