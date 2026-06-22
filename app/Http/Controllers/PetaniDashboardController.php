<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\View\View;

class PetaniDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $productCount = Product::where('user_id', $user->id)->count();

        // Jumlah produk aktif (published) milik petani per kategori, untuk etalase.
        $categoryCounts = Product::query()
            ->where('user_id', $user->id)
            ->where('status', Product::STATUS_PUBLISHED)
            ->selectRaw('kategori, count(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $revenueRows = CustomerOrder::query()
            ->where('seller_id', $user->id)
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->selectRaw('sales_channel, sum(total_price) as revenue')
            ->groupBy('sales_channel')
            ->pluck('revenue', 'sales_channel');

        $revenueByChannel = [
            Product::SALES_CHANNEL_MANDIRI => (float) ($revenueRows[Product::SALES_CHANNEL_MANDIRI] ?? 0),
            Product::SALES_CHANNEL_GAPOKTAN => (float) ($revenueRows[Product::SALES_CHANNEL_GAPOKTAN] ?? 0),
        ];
        $totalRevenue = array_sum($revenueByChannel);
        $maxRevenue = max($revenueByChannel) ?: 1;

        $paidOrders = CustomerOrder::query()
            ->where('seller_id', $user->id)
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID);

        // Pesanan baru = sudah dibayar tetapi belum mulai diproses penjual.
        $newOrdersCount = (clone $paidOrders)
            ->where('fulfillment_status', CustomerOrder::FULFILLMENT_PENDING)
            ->count();

        $recentOrders = (clone $paidOrders)
            ->with(['customer', 'product'])
            ->latest('paid_at')
            ->limit(5)
            ->get();

        // Statistik penjualan per kategori produk (dari pesanan terbayar).
        // Dikelompokkan langsung dari data penjualan agar totalnya selalu sama
        // dengan total pendapatan; produk tanpa kategori masuk ke "Lainnya".
        $salesRows = CustomerOrder::query()
            ->where('customer_orders.seller_id', $user->id)
            ->where('customer_orders.payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->join('products', 'customer_orders.product_id', '=', 'products.id')
            ->selectRaw('products.kategori as kategori, sum(customer_orders.total_price) as revenue, sum(customer_orders.quantity) as qty')
            ->groupBy('products.kategori')
            ->get();

        $byCategory = [];

        foreach ($salesRows as $row) {
            $key = $row->kategori ?: 'lainnya';
            $byCategory[$key]['revenue'] = ($byCategory[$key]['revenue'] ?? 0) + (float) $row->revenue;
            $byCategory[$key]['qty'] = ($byCategory[$key]['qty'] ?? 0) + (int) $row->qty;
        }

        // Sertakan juga kategori produk milik petani yang belum ada penjualannya.
        Product::query()
            ->where('user_id', $user->id)
            ->pluck('kategori')
            ->each(function ($kategori) use (&$byCategory) {
                $key = $kategori ?: 'lainnya';
                $byCategory[$key] ??= ['revenue' => 0, 'qty' => 0];
            });

        $categorySales = collect($byCategory)
            ->map(fn ($value, $key) => [
                'label' => Product::CATEGORIES[$key] ?? 'Lainnya',
                'revenue' => (float) $value['revenue'],
                'qty' => (int) $value['qty'],
            ])
            ->sortByDesc('revenue')
            ->values();

        $maxCategoryRevenue = (float) ($categorySales->max('revenue') ?: 1);

        // Rating toko = rata-rata rating dari semua ulasan produk milik petani ini.
        $storeRatingAvg = ProductReview::query()
            ->join('products', 'product_reviews.product_id', '=', 'products.id')
            ->where('products.user_id', $user->id)
            ->avg('product_reviews.rating');
        $storeRatingCount = ProductReview::query()
            ->join('products', 'product_reviews.product_id', '=', 'products.id')
            ->where('products.user_id', $user->id)
            ->count();

        return view('dashboard.petani', [
            'user' => $user,
            'productCount' => $productCount,
            'categoryCounts' => $categoryCounts,
            'revenueByChannel' => $revenueByChannel,
            'totalRevenue' => $totalRevenue,
            'maxRevenue' => $maxRevenue,
            'newOrdersCount' => $newOrdersCount,
            'recentOrders' => $recentOrders,
            'categorySales' => $categorySales,
            'maxCategoryRevenue' => $maxCategoryRevenue,
            'storeRatingAvg' => $storeRatingAvg,
            'storeRatingCount' => $storeRatingCount,
        ]);
    }
}
