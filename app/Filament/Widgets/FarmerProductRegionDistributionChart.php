<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class FarmerProductRegionDistributionChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Petani/Produk per Wilayah';

    protected ?string $description = 'Jumlah petani dan produk terdaftar berdasarkan kecamatan.';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $regions = User::query()
            ->where('role', 'petani')
            ->withCount('products')
            ->get(['id', 'kecamatan'])
            ->groupBy(fn (User $farmer): string => $farmer->kecamatan ?: 'Belum diisi')
            ->map(fn ($farmers): array => [
                'farmers' => $farmers->count(),
                'products' => $farmers->sum('products_count'),
            ])
            ->sortByDesc(fn (array $region): int => $region['farmers'] + $region['products'])
            ->take(8);

        $labels = $regions->keys()->values()->all() ?: ['Belum ada data'];
        $farmers = $regions->pluck('farmers')->values()->all() ?: [0];
        $products = $regions->pluck('products')->values()->all() ?: [0];

        return [
            'datasets' => [
                [
                    'label' => 'Petani',
                    'data' => $farmers,
                    'backgroundColor' => '#059669',
                    'borderColor' => '#047857',
                ],
                [
                    'label' => 'Produk',
                    'data' => $products,
                    'backgroundColor' => '#f59e0b',
                    'borderColor' => '#d97706',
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
