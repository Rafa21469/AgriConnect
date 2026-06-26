<?php

namespace App\Filament\Resources\GapoktanTransactions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GapoktanTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('gapoktan.nama_gapoktan')
                    ->label('Gapoktan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customerOrder.id')
                    ->label('Order')
                    ->formatStateUsing(fn ($state): string => '#' . $state)
                    ->sortable(),
                TextColumn::make('customerOrder.product.nama_produk')
                    ->label('Produk')
                    ->limit(30)
                    ->searchable(),
                TextColumn::make('customerOrder.seller.name')
                    ->label('Penjual')
                    ->searchable(),
                TextColumn::make('gross_amount')
                    ->label('Kotor')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('komisi_persen')
                    ->label('Komisi %')
                    ->formatStateUsing(fn ($state): string => rtrim(rtrim(number_format((float) $state, 2, '.', ''), '0'), '.') . '%')
                    ->sortable(),
                TextColumn::make('komisi_amount')
                    ->label('Komisi')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('gapoktan')
                    ->relationship('gapoktan', 'nama_gapoktan')
                    ->searchable()
                    ->preload()
                    ->label('Gapoktan'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
