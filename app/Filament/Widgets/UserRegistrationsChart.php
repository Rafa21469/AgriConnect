<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class UserRegistrationsChart extends ChartWidget
{
    protected ?string $heading = 'Pengguna Baru Bergabung';

    protected ?string $description = 'Jumlah pengguna yang bergabung ke AgriConnect dalam 12 bulan terakhir.';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 0;

    protected function getData(): array
    {
        $start = now()->subMonths(11)->startOfMonth();
        $months = collect(range(0, 11))->map(fn (int $offset): Carbon => $start->copy()->addMonths($offset));

        $users = User::query()
            ->where('created_at', '>=', $start)
            ->get(['role', 'created_at']);

        $countFor = function (?string $role) use ($users, $months): array {
            $grouped = $users
                ->when($role !== null, fn ($collection) => $collection->where('role', $role))
                ->groupBy(fn (User $user): string => $user->created_at->format('Y-m'))
                ->map->count();

            return $months
                ->map(fn (Carbon $month): int => $grouped->get($month->format('Y-m'), 0))
                ->all();
        };

        return [
            'datasets' => [
                [
                    'label' => 'Total pengguna',
                    'data' => $countFor(null),
                    'borderColor' => '#047857',
                    'backgroundColor' => 'rgba(5, 150, 105, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Petani',
                    'data' => $countFor('petani'),
                    'borderColor' => '#16a34a',
                    'backgroundColor' => 'rgba(22, 163, 74, 0)',
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Customer',
                    'data' => $countFor('customer'),
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0)',
                    'tension' => 0.35,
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
