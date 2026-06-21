<?php

namespace App\Filament\Widgets;

use App\Models\CustomerOrder;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminFeeRevenueOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $paid = CustomerOrder::query()->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID);

        $totalFee = (float) (clone $paid)->sum('admin_fee');
        $monthFee = (float) (clone $paid)->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('admin_fee');
        $paidCount = (clone $paid)->count();

        $ratePercent = (int) round(CustomerOrder::ADMIN_FEE_RATE * 100);

        return [
            Stat::make('Total Pendapatan Admin', 'Rp ' . number_format($totalFee, 0, ',', '.'))
                ->description('Akumulasi biaya layanan ' . $ratePercent . '% dari transaksi terbayar')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($monthFee, 0, ',', '.'))
                ->description('Biaya layanan terkumpul pada ' . now()->translatedFormat('F Y'))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),

            Stat::make('Transaksi Terbayar', number_format($paidCount, 0, ',', '.'))
                ->description('Jumlah pesanan yang sudah dibayar')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('gray'),
        ];
    }
}
