<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_produk')
                    ->label('Produk')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Petani')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => \App\Models\Product::CATEGORIES[$state] ?? 'Lainnya')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('sales_channel')
                    ->label('Metode')
                    ->formatStateUsing(fn (string $state): string => $state === 'gapoktan' ? 'Gapoktan' : 'Mandiri')
                    ->sortable(),
                TextColumn::make('gapoktan.nama_gapoktan')
                    ->label('Gapoktan')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('status')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'menunggu_gapoktan' => 'Menunggu Gapoktan',
                        'ditolak' => 'Ditolak',
                        default => 'Tampil',
                    })
                    ->sortable(),
                TextColumn::make('harga')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('stok')
                    ->sortable(),
                ToggleColumn::make('is_featured')
                    ->label('Landing Page')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_featured')
                    ->label('Tampil di Landing Page'),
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
