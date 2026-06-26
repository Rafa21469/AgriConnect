<?php

namespace App\Filament\Pages;

use App\Models\PlatformSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Pengaturan komisi gapoktan global. Persentase ini dipotong dari setiap
 * penjualan via gapoktan dan terkumpul di kas gapoktan terkait.
 */
class GapoktanCommissionSettings extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-receipt-percent';

    protected static string|\UnitEnum|null $navigationGroup = 'Gapoktan';

    protected static ?string $navigationLabel = 'Pengaturan Komisi';

    protected static ?string $title = 'Pengaturan Komisi Gapoktan';

    protected static ?string $slug = 'komisi-gapoktan';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.gapoktan-commission-settings';

    /**
     * Komisi global saat ini (persen), untuk ditampilkan di view.
     */
    public function getKomisiPersen(): float
    {
        return PlatformSetting::gapoktanKomisiPersen();
    }

    public function editKomisiAction(): Action
    {
        return Action::make('editKomisi')
            ->label('Ubah Komisi')
            ->icon('heroicon-o-percent-badge')
            ->color('primary')
            ->modalHeading('Ubah Komisi Gapoktan')
            ->modalSubmitActionLabel('Simpan')
            ->fillForm(fn (): array => [
                'komisi_persen' => $this->getKomisiPersen(),
            ])
            ->schema([
                TextInput::make('komisi_persen')
                    ->label('Komisi Gapoktan (%)')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(100)
                    ->step(0.01)
                    ->suffix('%')
                    ->helperText('Berlaku global untuk semua gapoktan. Dipotong dari subtotal produk pada setiap penjualan via gapoktan.'),
            ])
            ->action(function (array $data): void {
                PlatformSetting::set(
                    PlatformSetting::KEY_GAPOKTAN_KOMISI_PERSEN,
                    (string) $data['komisi_persen'],
                );

                Notification::make()
                    ->title('Komisi gapoktan berhasil diperbarui.')
                    ->success()
                    ->send();
            });
    }
}
