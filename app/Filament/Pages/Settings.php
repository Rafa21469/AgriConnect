<?php

namespace App\Filament\Pages;

use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class Settings extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'lucide-settings';

    protected static string|\UnitEnum|null $navigationGroup = 'Lainnya';

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static ?string $title = 'Pengaturan Akun';

    protected static ?string $slug = 'pengaturan';

    protected static ?int $navigationSort = 91;

    protected string $view = 'filament.pages.settings';

    /**
     * Jumlah akun admin yang tersedia.
     */
    public function getAdminCount(): int
    {
        return User::where('role', 'admin')->count();
    }

    /**
     * Akun hanya boleh dihapus jika masih ada minimal 1 admin lain (total >= 2).
     */
    public function canDeleteAccount(): bool
    {
        return $this->getAdminCount() >= 2;
    }

    public function editAvatarAction(): Action
    {
        return Action::make('editAvatar')
            ->label('Ubah Foto')
            ->icon('lucide-camera')
            ->color('primary')
            ->modalHeading('Ubah Foto Profil')
            ->modalSubmitActionLabel('Simpan')
            ->fillForm(fn (): array => [
                'avatar' => Filament::auth()->user()->hasUploadedAvatar()
                    ? Filament::auth()->user()->avatar
                    : null,
            ])
            ->schema([
                FileUpload::make('avatar')
                    ->label('Foto Profil')
                    ->avatar()
                    ->image()
                    ->disk('public')
                    ->directory('avatars')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/jpeg', 'image/png'])
                    ->helperText('Format JPG, JPEG, atau PNG. Maksimal 2 MB.'),
            ])
            ->action(function (array $data): void {
                $user = Filament::auth()->user();
                $newAvatar = $data['avatar'] ?? null;

                // Hapus foto unggahan lama bila diganti dengan yang baru.
                if ($user->hasUploadedAvatar() && $user->avatar !== $newAvatar) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $user->update(['avatar' => $newAvatar]);

                Notification::make()
                    ->title('Foto profil berhasil diperbarui.')
                    ->success()
                    ->send();
            });
    }

    public function editUsernameAction(): Action
    {
        return Action::make('editUsername')
            ->label('Ubah Username')
            ->icon('lucide-users')
            ->color('primary')
            ->modalHeading('Ubah Username')
            ->modalSubmitActionLabel('Simpan')
            ->fillForm(fn (): array => [
                'name' => Filament::auth()->user()->name,
            ])
            ->schema([
                TextInput::make('name')
                    ->label('Username')
                    ->required()
                    ->maxLength(255),
            ])
            ->action(function (array $data): void {
                Filament::auth()->user()->update([
                    'name' => $data['name'],
                ]);

                Notification::make()
                    ->title('Username berhasil diperbarui.')
                    ->success()
                    ->send();
            });
    }

    public function editPasswordAction(): Action
    {
        return Action::make('editPassword')
            ->label('Ubah Kata Sandi')
            ->icon('lucide-settings')
            ->color('primary')
            ->modalHeading('Ubah Kata Sandi')
            ->modalSubmitActionLabel('Simpan')
            ->schema([
                TextInput::make('current_password')
                    ->label('Kata Sandi Saat Ini')
                    ->password()
                    ->revealable()
                    ->required()
                    ->currentPassword(),
                TextInput::make('password')
                    ->label('Kata Sandi Baru')
                    ->password()
                    ->revealable()
                    ->required()
                    ->rule(Password::default())
                    ->confirmed(),
                TextInput::make('password_confirmation')
                    ->label('Konfirmasi Kata Sandi Baru')
                    ->password()
                    ->revealable()
                    ->required()
                    ->dehydrated(false),
            ])
            ->action(function (array $data): void {
                Filament::auth()->user()->update([
                    'password' => Hash::make($data['password']),
                ]);

                Notification::make()
                    ->title('Kata sandi berhasil diperbarui.')
                    ->success()
                    ->send();
            });
    }

    public function deleteAccountAction(): Action
    {
        return Action::make('deleteAccount')
            ->label('Hapus Akun')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->disabled(fn (): bool => ! $this->canDeleteAccount())
            ->requiresConfirmation()
            ->modalIcon('heroicon-o-exclamation-triangle')
            ->modalHeading('Hapus Akun Admin')
            ->modalDescription('Tindakan ini permanen dan tidak dapat dibatalkan. Akun admin Anda akan dihapus dan Anda akan keluar dari sistem.')
            ->modalSubmitActionLabel('Ya, hapus akun saya')
            ->action(function () {
                // Pengaman ganda: pastikan masih ada admin lain sebelum menghapus.
                if (! $this->canDeleteAccount()) {
                    Notification::make()
                        ->title('Tidak dapat menghapus akun.')
                        ->body('Harus ada minimal satu akun admin lain yang tersedia.')
                        ->danger()
                        ->send();

                    return;
                }

                $user = Filament::auth()->user();

                Filament::auth()->logout();
                $user->delete();

                Notification::make()
                    ->title('Akun admin berhasil dihapus.')
                    ->success()
                    ->send();

                $this->redirect(route('filament.admin.auth.login'));
            });
    }
}
