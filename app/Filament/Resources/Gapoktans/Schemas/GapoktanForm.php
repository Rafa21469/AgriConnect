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
                    ->preload()
                    ->required()
                    ->helperText('Lokasi gapoktan otomatis mengikuti lokasi profil ketua yang dipilih.'),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
                // Lokasi dikunci: diisi otomatis dari profil ketua saat disimpan (lihat Gapoktan::booted()).
                TextInput::make('provinsi')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Mengikuti lokasi ketua'),
                TextInput::make('kabupaten_kota')
                    ->label('Kabupaten/Kota')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Mengikuti lokasi ketua'),
                TextInput::make('kecamatan')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Mengikuti lokasi ketua'),
                TextInput::make('desa')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Mengikuti lokasi ketua'),
            ]);
    }
}
