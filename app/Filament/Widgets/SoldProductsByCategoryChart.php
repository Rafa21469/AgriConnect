<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\GroupsProductsByName;
use App\Models\CustomerOrder;
use App\Models\Product;
use Filament\Widgets\ChartWidget;

class SoldProductsByCategoryChart extends ChartWidget
{
    use GroupsProductsByName;

    protected ?string $heading = 'Kategori Produk Terjual';

    protected ?string $description = 'Jumlah unit produk terjual (pesanan terbayar) berdasarkan kategori.';

    protected static ?int $sort = 5;

    protected function getData(): array
    {
        $rows = CustomerOrder::query()
            ->where('customer_orders.payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->join('products', 'customer_orders.product_id', '=', 'products.id')
            ->selectRaw('products.kategori as kategori, SUM(customer_orders.quantity) as qty')
            ->groupBy('products.kategori')
            ->get();

        $grouped = [];
        foreach ($rows as $row) {
            $label = Product::CATEGORIES[$row->kategori ?? ''] ?? 'Lainnya';
            $grouped[$label] = ($grouped[$label] ?? 0) + (int) $row->qty;
        }

        arsort($grouped);

        $labels = array_keys($grouped) ?: ['Belum ada data'];
        $data = array_values($grouped) ?: [0];

        return [
            'datasets' => [
                [
                    'label' => 'Unit terjual',
                    'data' => $data,
                    'backgroundColor' => $this->chartColors(count($data)),
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
