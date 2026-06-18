<?php

namespace App\Services;

use App\Models\CustomerOrder;
use App\Models\Product;
use App\Models\User;

class AgrivoContextBuilder
{
    private const LOW_STOCK_THRESHOLD = 5;

    public function build(User $user): string
    {
        $context = match (true) {
            $user->isPetani() => $this->buildForPetani($user),
            $user->isAdmin() => $this->buildForAdmin(),
            default => $this->buildForCustomer($user),
        };

        return <<<TEXT
        Kamu adalah Agrivo AI, asisten untuk platform marketplace pertanian AgriConnect.
        Jawab dalam Bahasa Indonesia, ringkas, dan gunakan data berikut sebagai sumber kebenaran utama.
        Jika data tidak cukup untuk menjawab, katakan terus terang bahwa datanya belum tersedia.

        Data terkini untuk pengguna ini ({$user->name}, role: {$user->role}):
        {$context}
        TEXT;
    }

    private function buildForPetani(User $user): string
    {
        $products = $user->products()->get(['id', 'nama_produk', 'stok', 'harga', 'status']);

        if ($products->isEmpty()) {
            return '- Belum ada produk yang didaftarkan oleh petani ini.';
        }

        $lowStock = $products->where('stok', '<=', self::LOW_STOCK_THRESHOLD);

        $sales = CustomerOrder::where('seller_id', $user->id)
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->get();

        $totalRevenue = $sales->sum('total_price');
        $totalOrders = $sales->count();

        $topProducts = $sales->groupBy('product_id')
            ->map(fn ($orders) => $orders->sum('quantity'))
            ->sortDesc()
            ->take(3)
            ->keys()
            ->map(fn ($productId) => $products->firstWhere('id', $productId)?->nama_produk ?? "Produk #{$productId}");

        $lines = [
            "Total produk: {$products->count()}",
            "Total pesanan terbayar: {$totalOrders}",
            'Total pendapatan terbayar: Rp ' . number_format((float) $totalRevenue, 0, ',', '.'),
        ];

        $lines[] = $lowStock->isEmpty()
            ? '- Tidak ada produk dengan stok rendah (<= ' . self::LOW_STOCK_THRESHOLD . ').'
            : '- Produk stok rendah: ' . $lowStock->map(fn ($p) => "{$p->nama_produk} (stok {$p->stok})")->implode(', ');

        if ($topProducts->isNotEmpty()) {
            $lines[] = '- Produk terlaris: ' . $topProducts->implode(', ');
        }

        $lines[] = '- Daftar semua produk: ' . $products->map(fn ($p) => "{$p->nama_produk} (stok {$p->stok}, harga Rp " . number_format((float) $p->harga, 0, ',', '.') . ', status ' . $p->status . ')')->implode('; ');

        return implode("\n", $lines);
    }

    private function buildForCustomer(User $user): string
    {
        $availableProducts = Product::where('status', Product::STATUS_PUBLISHED)
            ->where('stok', '>', 0)
            ->latest()
            ->limit(15)
            ->get(['nama_produk', 'harga', 'stok', 'sales_channel']);

        $myOrders = CustomerOrder::where('customer_id', $user->id)
            ->latest()
            ->limit(10)
            ->with('product')
            ->get();

        $lines = [];

        $lines[] = $availableProducts->isEmpty()
            ? '- Belum ada produk yang tersedia di marketplace.'
            : '- Produk tersedia di marketplace: ' . $availableProducts->map(fn ($p) => "{$p->nama_produk} (Rp " . number_format((float) $p->harga, 0, ',', '.') . ", stok {$p->stok})")->implode('; ');

        $lines[] = $myOrders->isEmpty()
            ? '- Pelanggan ini belum punya riwayat pesanan.'
            : '- Riwayat pesanan terakhir: ' . $myOrders->map(fn ($o) => ($o->product->nama_produk ?? 'Produk dihapus') . " (status {$o->status}, bayar {$o->payment_status})")->implode('; ');

        return implode("\n", $lines);
    }

    private function buildForAdmin(): string
    {
        $productCounts = Product::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalRevenue = CustomerOrder::where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)->sum('total_price');
        $totalPaidOrders = CustomerOrder::where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)->count();

        $lowStock = Product::where('status', Product::STATUS_PUBLISHED)
            ->where('stok', '<=', self::LOW_STOCK_THRESHOLD)
            ->get(['nama_produk', 'stok']);

        $lines = [
            'Jumlah produk per status: ' . $productCounts->map(fn ($total, $status) => "{$status}: {$total}")->implode(', '),
            "Total pesanan terbayar (platform): {$totalPaidOrders}",
            'Total pendapatan terbayar (platform): Rp ' . number_format((float) $totalRevenue, 0, ',', '.'),
        ];

        $lines[] = $lowStock->isEmpty()
            ? '- Tidak ada produk published dengan stok rendah (<= ' . self::LOW_STOCK_THRESHOLD . ').'
            : '- Produk published stok rendah: ' . $lowStock->map(fn ($p) => "{$p->nama_produk} (stok {$p->stok})")->implode(', ');

        return implode("\n", $lines);
    }
}
