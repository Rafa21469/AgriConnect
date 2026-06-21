<?php

namespace App\Filament\Resources\Gapoktans;

use App\Filament\Resources\Gapoktans\Pages\CreateGapoktan;
use App\Filament\Resources\Gapoktans\Pages\EditGapoktan;
use App\Filament\Resources\Gapoktans\Pages\ListGapoktans;
use App\Filament\Resources\Gapoktans\Schemas\GapoktanForm;
use App\Filament\Resources\Gapoktans\Tables\GapoktansTable;
use App\Models\Gapoktan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class GapoktanResource extends Resource
{
    protected static ?string $model = Gapoktan::class;

    protected static string|BackedEnum|null $navigationIcon = 'lucide-blocks';

    protected static string|\UnitEnum|null $navigationGroup = 'Gapoktan';

    protected static ?string $navigationLabel = 'Data Gapoktan';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Gapoktan';

    protected static ?string $pluralModelLabel = 'Gapoktan';

    protected static ?string $recordTitleAttribute = 'nama_gapoktan';

    public static function form(Schema $schema): Schema
    {
        return GapoktanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GapoktansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGapoktans::route('/'),
            'create' => CreateGapoktan::route('/create'),
            'edit' => EditGapoktan::route('/{record}/edit'),
        ];
    }
}
