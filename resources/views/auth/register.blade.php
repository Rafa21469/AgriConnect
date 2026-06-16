<x-guest-layout>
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

        <form method="POST" action="{{ route('register') }}" class="mt-6">
            @csrf

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700">Nama</label>
                    <input id="name" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700">Email</label>
                    <input id="email" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com">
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

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                    <input id="password" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700">Konfirmasi Password</label>
                    <input id="password_confirmation" class="mt-2 block w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-sm text-slate-950 shadow-sm shadow-emerald-900/5 transition placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm font-semibold text-slate-500">
                    Dengan mendaftar, akun Anda akan masuk ke ekosistem AgriConnect.
                </p>

                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    Daftar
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
