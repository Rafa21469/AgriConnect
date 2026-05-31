<?php

namespace App\Filament\Resources\Gapoktans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GapoktanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_gapoktan')
                    ->label('Nama Gapoktan')
                    ->required()
                    ->maxLength(255),
                Select::make('ketua_id')
                    ->label('Ketua')
                    ->relationship('ketua', 'name')
                    ->searchable()
                    ->preload(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                TextInput::make('provinsi')
                    ->required()
                    ->maxLength(255),
                TextInput::make('kabupaten_kota')
                    ->label('Kabupaten/Kota')
                    ->required()
                    ->maxLength(255),
                TextInput::make('kecamatan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('desa')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}
