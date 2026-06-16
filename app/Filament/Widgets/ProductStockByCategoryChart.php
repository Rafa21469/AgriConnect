<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\GroupsProductsByName;
use App\Models\Product;
use Filament\Widgets\ChartWidget;

class ProductStockByCategoryChart extends ChartWidget
{
    use GroupsProductsByName;

    protected ?string $heading = 'Stok Produk per Kategori';

    protected ?string $description = 'Total stok produk tersedia berdasarkan kategori komoditas.';

    protected static ?int $sort = 4;

    protected function getData(): array
    {
        $stocks = Product::query()
            ->where('status', Product::STATUS_PUBLISHED)
            ->get(['nama_produk', 'stok'])
            ->groupBy(fn (Product $product): string => $this->categoryForProductName($product->nama_produk))
            ->map(fn ($items): int => $items->sum('stok'))
            ->sortDesc();

        $labels = $stocks->keys()->values()->all() ?: ['Belum ada data'];
        $data = $stocks->values()->all() ?: [0];

        return [
            'datasets' => [
                [
                    'label' => 'Total stok',
                    'data' => $data,
                    'backgroundColor' => $this->chartColors(count($data)),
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
