<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\GroupsProductsByName;
use App\Models\Product;
use Filament\Widgets\ChartWidget;

class HarvestByCommodityChart extends ChartWidget
{
    use GroupsProductsByName;

    protected ?string $heading = 'Hasil Panen per Komoditas';

    protected ?string $description = 'Perbandingan total stok hasil panen tercatat per jenis tanaman.';

    protected static ?int $sort = 2;

    public ?string $filter = 'year';

    protected function getData(): array
    {
        $products = Product::query()
            ->select(['nama_produk', 'stok', 'created_at'])
            ->when($this->filter !== 'all', fn ($query) => $query->where('created_at', '>=', $this->periodStart()))
            ->get();

        $totals = $products
            ->groupBy(fn (Product $product): string => $this->commodityForProductName($product->nama_produk))
            ->map(fn ($items): int => $items->sum('stok'))
            ->sortDesc()
            ->take(8);

        $labels = $totals->keys()->values()->all() ?: ['Belum ada data'];
        $data = $totals->values()->all() ?: [0];

        return [
            'datasets' => [
                [
                    'label' => 'Total hasil panen/stok',
                    'data' => $data,
                    'backgroundColor' => $this->chartColors(count($data)),
                    'borderColor' => '#047857',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getFilters(): ?array
    {
        return [
            '30d' => '30 hari terakhir',
            '90d' => '90 hari terakhir',
            'year' => '12 bulan terakhir',
            'all' => 'Semua periode',
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    private function periodStart(): \Illuminate\Support\Carbon
    {
        return match ($this->filter) {
            '30d' => now()->subDays(30)->startOfDay(),
            '90d' => now()->subDays(90)->startOfDay(),
            default => now()->subYear()->startOfDay(),
        };
    }
}
