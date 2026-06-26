<?php

namespace App\Filament\Resources\GapoktanDisbursements\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GapoktanDisbursementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('gapoktan.nama_gapoktan')
                    ->label('Gapoktan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('petani.name')
                    ->label('Petani')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('transaction.customerOrder.product.nama_produk')
                    ->label('Produk')
                    ->limit(30),
                TextColumn::make('amount')
                    ->label('Diterima')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'success' => 'completed',
                        'warning' => 'pending',
                    ])
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'completed' => 'Selesai',
                        'pending' => 'Pending',
                    ]),
                SelectFilter::make('gapoktan')
                    ->relationship('gapoktan', 'nama_gapoktan')
                    ->searchable()
                    ->preload()
                    ->label('Gapoktan'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
