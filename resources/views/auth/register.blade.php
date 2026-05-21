<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Nomor HP -->
        <div class="mt-4">
            <x-input-label for="no_hp" :value="__('Nomor HP')" />
            <x-text-input id="no_hp" class="block mt-1 w-full" type="tel" name="no_hp" :value="old('no_hp')" autocomplete="tel" placeholder="Contoh: 081234567890" />
            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Pilih Peran')" />
            <select id="role" name="role" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                <option value="">-- Pilih Peran --</option>
                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Pembeli (Customer)</option>
                <option value="petani" {{ old('role') == 'petani' ? 'selected' : '' }}>Petani</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Provinsi -->
        <div class="mt-4">
            <x-input-label for="provinsi" :value="__('Provinsi')" />
            <select id="provinsi" name="provinsi" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                <option value="">Pilih provinsi</option>
                <option value="DKI Jakarta" {{ old('provinsi') == 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                <option value="Jawa Barat" {{ old('provinsi') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                <option value="Jawa Tengah" {{ old('provinsi') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                <option value="Jawa Timur" {{ old('provinsi') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                <option value="Daerah Istimewa Yogyakarta" {{ old('provinsi') == 'Daerah Istimewa Yogyakarta' ? 'selected' : '' }}>Daerah Istimewa Yogyakarta</option>
            </select>
            <x-input-error :messages="$errors->get('provinsi')" class="mt-2" />
        </div>

        <!-- Kabupaten/Kota -->
        <div class="mt-4">
            <x-input-label for="kabupaten_kota" :value="__('Kabupaten / Kota')" />
            <select id="kabupaten_kota" name="kabupaten_kota" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                <option value="">Pilih kabupaten/kota</option>
            </select>
            <x-input-error :messages="$errors->get('kabupaten_kota')" class="mt-2" />
        </div>

        <!-- Kecamatan -->
        <div class="mt-4">
            <x-input-label for="kecamatan" :value="__('Kecamatan')" />
            <select id="kecamatan" name="kecamatan" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                <option value="">Pilih kecamatan</option>
            </select>
            <x-input-error :messages="$errors->get('kecamatan')" class="mt-2" />
        </div>

        <!-- Desa/Kelurahan -->
        <div class="mt-4">
            <x-input-label for="desa_kelurahan" :value="__('Desa / Kelurahan')" />
            <select id="desa_kelurahan" name="desa_kelurahan" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                <option value="">Pilih desa/kelurahan</option>
            </select>
            <x-input-error :messages="$errors->get('desa_kelurahan')" class="mt-2" />
        </div>

        <!-- Alamat Lengkap -->
        <div class="mt-4">
            <x-input-label for="alamat_lengkap" :value="__('Alamat Lengkap')" />
            <textarea id="alamat_lengkap" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" name="alamat_lengkap" autocomplete="street-address">{{ old('alamat_lengkap') }}</textarea>
            <x-input-error :messages="$errors->get('alamat_lengkap')" class="mt-2" />
        </div>

        <!-- Kode Pos -->
        <div class="mt-4">
            <x-input-label for="kode_pos" :value="__('Kode Pos')" />
            <x-text-input id="kode_pos" class="block mt-1 w-full" type="text" name="kode_pos" :value="old('kode_pos')" autocomplete="postal-code" />
            <x-input-error :messages="$errors->get('kode_pos')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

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
