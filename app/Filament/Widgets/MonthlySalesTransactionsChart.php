<?php

namespace App\Filament\Widgets;

use App\Models\CustomerOrder;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class MonthlySalesTransactionsChart extends ChartWidget
{
    protected ?string $heading = 'Transaksi Penjualan per Bulan';

    protected ?string $description = 'Jumlah transaksi penjualan platform dalam 12 bulan terakhir.';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $start = now()->subMonths(11)->startOfMonth();
        $months = collect(range(0, 11))->map(fn (int $offset): Carbon => $start->copy()->addMonths($offset));
        $orders = CustomerOrder::query()
            ->where('status', CustomerOrder::STATUS_CONFIRMED)
            ->where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn (CustomerOrder $order): string => $order->created_at->format('Y-m'))
            ->map->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah transaksi',
                    'data' => $months
                        ->map(fn (Carbon $month): int => $orders->get($month->format('Y-m'), 0))
                        ->all(),
                    'backgroundColor' => '#059669',
                    'borderColor' => '#047857',
                ],
            ],
            'labels' => $months
                ->map(fn (Carbon $month): string => $this->monthLabel($month))
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    private function monthLabel(Carbon $month): string
    {
        $months = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        return $months[$month->month] . ' ' . $month->format('Y');
    }
}
