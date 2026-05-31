<?php

namespace App\Filament\Resources\Gapoktans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GapoktansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_gapoktan')
                    ->label('Gapoktan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ketua.name')
                    ->label('Ketua')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kabupaten_kota')
                    ->label('Kabupaten/Kota')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kecamatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('members_count')
                    ->label('Anggota')
                    ->counts('members')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
