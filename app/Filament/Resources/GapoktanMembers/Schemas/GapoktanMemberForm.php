<?php

namespace App\Filament\Resources\GapoktanMembers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class GapoktanMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('gapoktan_id')
                    ->label('Gapoktan')
                    ->relationship('gapoktan', 'nama_gapoktan')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('role')
                    ->label('Role')
                    ->options([
                        'ketua' => 'Ketua',
                        'sekretaris' => 'Sekretaris',
                        'bendahara' => 'Bendahara',
                        'anggota' => 'Anggota',
                    ])
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                    ])
                    ->required(),
            ]);
    }
}
