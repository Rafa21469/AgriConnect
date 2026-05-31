<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('no_hp')
                    ->label('No. HP')
                    ->tel()
                    ->maxLength(20),
                Select::make('role')
                    ->label('Role')
                    ->options([
                        'admin' => 'Admin',
                        'petani' => 'Petani',
                        'customer' => 'Customer',
                    ])
                    ->required(),
                TextInput::make('provinsi')
                    ->maxLength(100),
                TextInput::make('kabupaten_kota')
                    ->label('Kabupaten/Kota')
                    ->maxLength(100),
                TextInput::make('kecamatan')
                    ->maxLength(100),
                TextInput::make('desa_kelurahan')
                    ->label('Desa/Kelurahan')
                    ->maxLength(100),
                TextInput::make('kode_pos')
                    ->label('Kode Pos')
                    ->maxLength(10),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
            ]);
    }
}
