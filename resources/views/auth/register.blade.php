<x-guest-layout>
    @php($isGoogle = ! empty($google))
    <div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase text-emerald-700">Buat akun</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-950">Bergabung dengan AgriConnect</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Daftar sebagai petani untuk mengelola hasil panen, atau sebagai customer untuk belanja produk pertanian segar.
                </p>
            </div>

            <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                Sudah punya akun?
            </a>
        </div>

        @unless ($isGoogle)
            <div class="mt-6">
                <a href="{{ route('auth.google.redirect') }}" class="inline-flex w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.24 1.4-1.65 4.1-5.5 4.1-3.31 0-6.01-2.74-6.01-6.12S8.69 5.96 12 5.96c1.88 0 3.14.8 3.86 1.49l2.63-2.53C16.86 3.36 14.65 2.4 12 2.4 6.98 2.4 2.9 6.48 2.9 11.5S6.98 20.6 12 20.6c5.4 0 8.97-3.8 8.97-9.15 0-.62-.07-1.09-.16-1.56H12z"/></svg>
                    Daftar dengan Google
                </a>

                <div class="my-6 flex items-center gap-4">
                    <span class="h-px flex-1 bg-slate-200"></span>
                    <span class="text-xs font-bold uppercase tracking-wide text-slate-400">atau isi data manual</span>
                    <span class="h-px flex-1 bg-slate-200"></span>
                </div>
            </div>
        @else
            <div class="mt-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                @if (! empty($google['avatar']))
                    <img src="{{ $google['avatar'] }}" alt="Foto profil" class="h-10 w-10 rounded-full">
                @endif
                <div class="text-sm">
                    <p class="font-bold text-emerald-800">Terhubung dengan Google</p>
                    <p class="text-emerald-700">{{ $google['email'] }} — lengkapi data di bawah untuk menyelesaikan pendaftaran.</p>
                </div>
            </div>
        @endunless

        <form method="POST" action="{{ route('register') }}" class="mt-6">
            @csrf

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700">Nama</label>
                    <input id="name" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="text" name="name" value="{{ old('name', $google['name'] ?? '') }}" required autofocus autocomplete="name" placeholder="Nama lengkap">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                    @if ($isGoogle)
                        <input id="email" class="mt-2 block w-full cursor-not-allowed rounded-xl border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-500 shadow-sm" type="email" value="{{ $google['email'] }}" disabled>
                        <p class="mt-1 text-xs font-semibold text-slate-400">Email diambil dari akun Google dan tidak bisa diubah.</p>
                    @else
                        <input id="email" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
                    @endif
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <label for="no_hp" class="block text-sm font-bold text-slate-700">Nomor HP</label>
                    <input id="no_hp" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="tel" name="no_hp" value="{{ old('no_hp') }}" autocomplete="tel" placeholder="Contoh: 081234567890">
                    <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                </div>

                <div>
                    <label for="role" class="block text-sm font-bold text-slate-700">Pilih Peran</label>
                    <select id="role" name="role" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm shadow-emerald-900/5 transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" required>
                        <option value="">-- Pilih Peran --</option>
                        <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Pembeli (Customer)</option>
                        <option value="petani" {{ old('role') == 'petani' ? 'selected' : '' }}>Petani</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                <div>
                    <label for="provinsi" class="block text-sm font-bold text-slate-700">Provinsi</label>
                    <select id="provinsi" name="provinsi" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm shadow-emerald-900/5 transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Pilih provinsi</option>
                        <option value="DKI Jakarta" {{ old('provinsi') == 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                        <option value="Jawa Barat" {{ old('provinsi') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                        <option value="Jawa Tengah" {{ old('provinsi') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                        <option value="Jawa Timur" {{ old('provinsi') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                        <option value="Daerah Istimewa Yogyakarta" {{ old('provinsi') == 'Daerah Istimewa Yogyakarta' ? 'selected' : '' }}>Daerah Istimewa Yogyakarta</option>
                    </select>
                    <x-input-error :messages="$errors->get('provinsi')" class="mt-2" />
                </div>

                <div>
                    <label for="kabupaten_kota" class="block text-sm font-bold text-slate-700">Kabupaten / Kota</label>
                    <select id="kabupaten_kota" name="kabupaten_kota" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm shadow-emerald-900/5 transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Pilih kabupaten/kota</option>
                    </select>
                    <x-input-error :messages="$errors->get('kabupaten_kota')" class="mt-2" />
                </div>

                <div>
                    <label for="kecamatan" class="block text-sm font-bold text-slate-700">Kecamatan</label>
                    <select id="kecamatan" name="kecamatan" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm shadow-emerald-900/5 transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Pilih kecamatan</option>
                    </select>
                    <x-input-error :messages="$errors->get('kecamatan')" class="mt-2" />
                </div>

                <div>
                    <label for="desa_kelurahan" class="block text-sm font-bold text-slate-700">Desa / Kelurahan</label>
                    <select id="desa_kelurahan" name="desa_kelurahan" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm shadow-emerald-900/5 transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Pilih desa/kelurahan</option>
                    </select>
                    <x-input-error :messages="$errors->get('desa_kelurahan')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <label for="alamat_lengkap" class="block text-sm font-bold text-slate-700">Alamat Lengkap</label>
                    <textarea id="alamat_lengkap" class="mt-2 block min-h-24 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" name="alamat_lengkap" autocomplete="street-address" placeholder="Tulis alamat lengkap">{{ old('alamat_lengkap') }}</textarea>
                    <x-input-error :messages="$errors->get('alamat_lengkap')" class="mt-2" />
                </div>

                <div>
                    <label for="kode_pos" class="block text-sm font-bold text-slate-700">Kode Pos</label>
                    <input id="kode_pos" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="text" name="kode_pos" value="{{ old('kode_pos') }}" autocomplete="postal-code" placeholder="Kode pos">
                    <x-input-error :messages="$errors->get('kode_pos')" class="mt-2" />
                </div>

                @if ($isGoogle)
                    <div class="md:col-span-2">
                        <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                        <input id="password" class="mt-2 block w-full cursor-not-allowed rounded-xl border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-400 shadow-sm" type="password" value="dummy-password" disabled>
                        <p class="mt-1 text-xs font-semibold text-slate-400">Tidak perlu password — Anda masuk lewat Google.</p>
                    </div>
                @else
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                        <div class="relative mt-2">
                            <input id="password" class="block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 pr-12 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                            <button type="button" @click="show = !show" tabindex="-1"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-400 transition hover:text-emerald-700">
                                <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg x-show="show" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 11 7 11 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61C3.35 8.36 1 12 1 12s4 7 11 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="M2 2l20 20"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div x-data="{ show: false }">
                        <label for="password_confirmation" class="block text-sm font-bold text-slate-700">Konfirmasi Password</label>
                        <div class="relative mt-2">
                            <input id="password_confirmation" class="block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 pr-12 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                            <button type="button" @click="show = !show" tabindex="-1"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute inset-y-0 right-0 grid w-12 place-items-center text-slate-400 transition hover:text-emerald-700">
                                <svg x-show="!show" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg x-show="show" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 11 7 11 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61C3.35 8.36 1 12 1 12s4 7 11 7a9.74 9.74 0 0 0 5.39-1.61"/><path d="M2 2l20 20"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                @endif
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm font-semibold text-slate-500">
                    Dengan mendaftar, akun Anda akan masuk ke ekosistem AgriConnect.
                </p>

                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    {{ $isGoogle ? 'Selesaikan Pendaftaran' : 'Daftar' }}
                </button>
            </div>
        </form>
    </div>

    <script>
        const regionData = {
            'DKI Jakarta': {
                'Jakarta Selatan': {
                    'Kebayoran Baru': ['Gandaria Selatan', 'Pulo'],
                    'Cilandak': ['Lebak Bulus', 'Pondok Labu']
                },
                'Jakarta Pusat': {
                    'Gambir': ['Cideng', 'Petojo Selatan'],
                    'Tanah Abang': ['Bendungan Hilir', 'Kebon Kacang']
                }
            },
            'Jawa Barat': {
                'Bandung': {
                    'Coblong': ['Dago', 'Lebakgede'],
                    'Sukajadi': ['Pasteur', 'Cidadap']
                },
                'Bekasi': {
                    'Bekasi Selatan': ['Jatiasih', 'Marga Mulya'],
                    'Bekasi Timur': ['Bantar Gebang', 'Rawalumbu']
                }
            },
            'Jawa Tengah': {
                'Semarang': {
                    'Semarang Tengah': ['Kedungmundu', 'Peterongan'],
                    'Gajahmungkur': ['Metro', 'Sambiroto']
                },
                'Surakarta': {
                    'Banjarsari': ['Jagalan', 'Jayengan'],
                    'Laweyan': ['Kleco', 'Sumber']
                }
            },
            'Jawa Timur': {
                'Surabaya': {
                    'Wonokromo': ['Rungkut Kidul', 'Bubutan'],
                    'Tambaksari': ['Jambangan', 'Gayungan']
                },
                'Malang': {
                    'Blimbing': ['Kauman', 'Sukun'],
                    'Klojen': ['Kauman', 'Klojen']
                }
            },
            'Daerah Istimewa Yogyakarta': {
                'Yogyakarta': {
                    'Jetis': ['Sendang', 'Tegal Panggung'],
                    'Danurejan': ['Prawirodirjan', 'Suryatmajan']
                },
                'Bantul': {
                    'Sewon': ['Wirokerten', 'Tempel'],
                    'Banguntapan': ['Banguntapan', 'Margorejo']
                }
            }
        };

        const provinceSelect = document.getElementById('provinsi');
        const citySelect = document.getElementById('kabupaten_kota');
        const districtSelect = document.getElementById('kecamatan');
        const villageSelect = document.getElementById('desa_kelurahan');

        const oldProvince = @json(old('provinsi'));
        const oldCity = @json(old('kabupaten_kota'));
        const oldDistrict = @json(old('kecamatan'));
        const oldVillage = @json(old('desa_kelurahan'));

        function populateSelect(select, values, selectedValue) {
            const placeholder = select.querySelector('option[value=""]');
            select.innerHTML = '';
            select.appendChild(placeholder || document.createElement('option'));
            if (!placeholder) {
                select.firstChild.value = '';
                select.firstChild.textContent = select === citySelect ? 'Pilih kabupaten/kota' : select === districtSelect ? 'Pilih kecamatan' : 'Pilih desa/kelurahan';
            }

            values.forEach(value => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;
                if (value === selectedValue) {
                    option.selected = true;
                }
                select.appendChild(option);
            });
        }

        function updateCities() {
            const province = provinceSelect.value;
            const cities = province && regionData[province] ? Object.keys(regionData[province]) : [];
            populateSelect(citySelect, cities, province === oldProvince ? oldCity : null);
        }

        function updateDistricts() {
            const province = provinceSelect.value;
            const city = citySelect.value;
            const districts = province && city && regionData[province] && regionData[province][city] ? Object.keys(regionData[province][city]) : [];
            populateSelect(districtSelect, districts, province === oldProvince && city === oldCity ? oldDistrict : null);
        }

        function updateVillages() {
            const province = provinceSelect.value;
            const city = citySelect.value;
            const district = districtSelect.value;
            const villages = province && city && district && regionData[province] && regionData[province][city] && regionData[province][city][district] ? regionData[province][city][district] : [];
            populateSelect(villageSelect, villages, province === oldProvince && city === oldCity && district === oldDistrict ? oldVillage : null);
        }

        provinceSelect.addEventListener('change', () => {
            updateCities();
            updateDistricts();
            updateVillages();
        });

        citySelect.addEventListener('change', () => {
            updateDistricts();
            updateVillages();
        });

        districtSelect.addEventListener('change', () => {
            updateVillages();
        });

        document.addEventListener('DOMContentLoaded', () => {
            updateCities();
            updateDistricts();
            updateVillages();
        });
    </script>
</x-guest-layout>
