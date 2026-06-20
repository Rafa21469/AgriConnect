<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class FarmerDistributionByProvinceChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Petani per Provinsi';

    protected ?string $description = 'Jumlah petani terdaftar berdasarkan provinsi.';

    protected static ?int $sort = 6;

    protected function getData(): array
    {
        $provinces = User::query()
            ->where('role', 'petani')
            ->get(['provinsi'])
            ->groupBy(fn (User $farmer): string => $farmer->provinsi ?: 'Belum diisi')
            ->map(fn ($farmers): int => $farmers->count())
            ->sortDesc();

        $labels = $provinces->keys()->values()->all() ?: ['Belum ada data'];
        $data = $provinces->values()->all() ?: [0];

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah petani',
                    'data' => $data,
                    'backgroundColor' => '#059669',
                    'borderColor' => '#047857',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
