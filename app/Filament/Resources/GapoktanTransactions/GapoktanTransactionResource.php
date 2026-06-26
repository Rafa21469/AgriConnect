<?php

namespace App\Filament\Resources\GapoktanTransactions;

use App\Filament\Resources\GapoktanTransactions\Pages\ListGapoktanTransactions;
use App\Filament\Resources\GapoktanTransactions\Tables\GapoktanTransactionsTable;
use App\Models\GapoktanTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class GapoktanTransactionResource extends Resource
{
    protected static ?string $model = GapoktanTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|\UnitEnum|null $navigationGroup = 'Gapoktan';

    protected static ?string $navigationLabel = 'Transaksi Komisi';

    protected static ?int $navigationSort = 6;

    protected static ?string $modelLabel = 'Transaksi Komisi';

    protected static ?string $pluralModelLabel = 'Transaksi Komisi';

    protected static ?string $recordTitleAttribute = 'id';

    // Data dihasilkan otomatis dari pembayaran; resource ini hanya untuk audit.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return GapoktanTransactionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGapoktanTransactions::route('/'),
        ];
    }
}
