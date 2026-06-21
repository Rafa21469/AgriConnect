<?php

namespace App\Filament\Widgets;

use App\Models\CustomerOrder;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class MonthlyAdminFeeChart extends ChartWidget
{
    protected ?string $heading = 'Pendapatan Admin per Bulan';

    protected ?string $description = 'Biaya layanan platform dari transaksi terbayar dalam 12 bulan terakhir.';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $start = now()->subMonths(11)->startOfMonth();
        $months = collect(range(0, 11))->map(fn (int $offset): Carbon => $start->copy()->addMonths($offset));

        $fees = CustomerOrder::query()
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->where('paid_at', '>=', $start)
            ->get(['paid_at', 'admin_fee'])
            ->groupBy(fn (CustomerOrder $order): string => $order->paid_at->format('Y-m'))
            ->map(fn ($group): float => (float) $group->sum('admin_fee'));

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan admin (Rp)',
                    'data' => $months
                        ->map(fn (Carbon $month): float => $fees->get($month->format('Y-m'), 0))
                        ->all(),
                    'backgroundColor' => 'rgba(5, 150, 105, 0.15)',
                    'borderColor' => '#047857',
                    'fill' => true,
                ],
            ],
            'labels' => $months
                ->map(fn (Carbon $month): string => $this->monthLabel($month))
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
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
