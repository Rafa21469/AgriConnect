<?php

namespace App\Filament\Widgets;

use App\Models\Gapoktan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

/**
 * Kas gapoktan: total komisi yang terkumpul per gapoktan dari penjualan via
 * gapoktan. Dihitung lewat subquery ke gapoktan_transactions, jadi tidak
 * membutuhkan relasi tambahan pada model Gapoktan.
 */
class GapoktanCashOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Kas Gapoktan')
            ->description('Total komisi yang terkumpul di kas tiap gapoktan dari penjualan via gapoktan.')
            ->query(
                Gapoktan::query()
                    ->select('gapoktans.*')
                    ->selectRaw('(select coalesce(sum(komisi_amount), 0) from gapoktan_transactions where gapoktan_transactions.gapoktan_id = gapoktans.id) as kas_komisi')
                    ->selectRaw('(select count(*) from gapoktan_transactions where gapoktan_transactions.gapoktan_id = gapoktans.id) as transaksi_count')
            )
            ->columns([
                TextColumn::make('nama_gapoktan')
                    ->label('Gapoktan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ketua.name')
                    ->label('Ketua')
                    ->sortable(),
                TextColumn::make('transaksi_count')
                    ->label('Transaksi')
                    ->sortable(),
                TextColumn::make('kas_komisi')
                    ->label('Kas Komisi')
                    ->sortable()
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.')),
            ])
            ->defaultSort('kas_komisi', 'desc')
            ->paginated([10, 25, 50]);
    }
}
