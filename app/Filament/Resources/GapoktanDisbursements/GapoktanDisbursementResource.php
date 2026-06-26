<?php

namespace App\Filament\Resources\GapoktanDisbursements;

use App\Filament\Resources\GapoktanDisbursements\Pages\ListGapoktanDisbursements;
use App\Filament\Resources\GapoktanDisbursements\Tables\GapoktanDisbursementsTable;
use App\Models\GapoktanDisbursement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class GapoktanDisbursementResource extends Resource
{
    protected static ?string $model = GapoktanDisbursement::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-down-tray';

    protected static string|\UnitEnum|null $navigationGroup = 'Gapoktan';

    protected static ?string $navigationLabel = 'Pencairan Petani';

    protected static ?int $navigationSort = 7;

    protected static ?string $modelLabel = 'Pencairan';

    protected static ?string $pluralModelLabel = 'Pencairan Petani';

    protected static ?string $recordTitleAttribute = 'id';

    // Data dihasilkan otomatis dari pembayaran; resource ini hanya untuk audit.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return GapoktanDisbursementsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGapoktanDisbursements::route('/'),
        ];
    }
}
