<?php

namespace App\Filament\Resources\GapoktanMembers;

use App\Filament\Resources\GapoktanMembers\Pages\CreateGapoktanMember;
use App\Filament\Resources\GapoktanMembers\Pages\EditGapoktanMember;
use App\Filament\Resources\GapoktanMembers\Pages\ListGapoktanMembers;
use App\Filament\Resources\GapoktanMembers\Schemas\GapoktanMemberForm;
use App\Filament\Resources\GapoktanMembers\Tables\GapoktanMembersTable;
use App\Models\GapoktanMember;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GapoktanMemberResource extends Resource
{
    protected static ?string $model = GapoktanMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Gapoktan';

    protected static ?string $navigationLabel = 'Anggota Gapoktan';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'Anggota Gapoktan';

    protected static ?string $pluralModelLabel = 'Anggota Gapoktan';

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return GapoktanMemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GapoktanMembersTable::configure($table);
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
            'index' => ListGapoktanMembers::route('/'),
            'create' => CreateGapoktanMember::route('/create'),
            'edit' => EditGapoktanMember::route('/{record}/edit'),
        ];
    }
}
