<x-filament-panels::page>
    <div style="display:flex; flex-direction:column; gap:1.5rem;">
        {{-- Foto Profil --}}
        <x-filament::section
            icon="lucide-camera"
            heading="Foto Profil"
            description="Unggah atau ganti foto profil akun admin Anda."
        >
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                <div style="display:flex; align-items:center; gap:1rem;">
                    @php $avatarUrl = \Filament\Facades\Filament::auth()->user()->avatarUrl(); @endphp
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto profil" style="height:4rem; width:4rem; border-radius:9999px; object-fit:cover;">
                    @else
                        <div style="height:4rem; width:4rem; border-radius:9999px; display:grid; place-items:center; background:#d1fae5; color:#047857; font-weight:700; font-size:1.5rem;">
                            {{ strtoupper(mb_substr(\Filament\Facades\Filament::auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <p style="margin:0; font-size:0.8125rem; color:#6b7280;">JPG, JPEG, atau PNG. Maks 2 MB.</p>
                </div>
                {{ $this->editAvatarAction }}
            </div>
        </x-filament::section>

        {{-- Ubah Username --}}
        <x-filament::section
            icon="lucide-users"
            heading="Username"
            description="Ubah nama pengguna (username) akun admin Anda."
        >
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                <p style="margin:0; font-size:0.875rem;">
                    Username saat ini:
                    <span style="font-weight:700;">{{ \Filament\Facades\Filament::auth()->user()->name }}</span>
                </p>
                {{ $this->editUsernameAction }}
            </div>
        </x-filament::section>

        {{-- Ubah Kata Sandi --}}
        <x-filament::section
            icon="lucide-settings"
            heading="Kata Sandi"
            description="Perbarui kata sandi untuk menjaga keamanan akun Anda."
        >
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                <p style="margin:0; font-size:0.875rem; color:#6b7280;">
                    Demi keamanan, Anda perlu memasukkan kata sandi saat ini untuk menggantinya.
                </p>
                {{ $this->editPasswordAction }}
            </div>
        </x-filament::section>

        {{-- Hapus Akun --}}
        <x-filament::section
            icon="heroicon-o-exclamation-triangle"
            heading="Hapus Akun"
            description="Menghapus akun bersifat permanen dan tidak dapat dibatalkan."
        >
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                @if ($this->canDeleteAccount())
                    <p style="margin:0; font-size:0.875rem; color:#6b7280;">
                        Akun Anda akan dihapus permanen dan Anda akan keluar dari sistem.
                    </p>
                @else
                    <p style="margin:0; font-size:0.875rem; color:#b45309;">
                        Akun ini <strong>tidak dapat dihapus</strong> karena hanya tersisa
                        <strong>1 akun admin</strong>. Harus ada minimal satu admin lain terlebih dahulu.
                    </p>
                @endif
                {{ $this->deleteAccountAction }}
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
