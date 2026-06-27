<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\GapoktanDisbursement;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\PricePredictionService;
use Illuminate\View\View;

class PetaniDashboardController extends Controller
{
    public function index(PricePredictionService $predictor): View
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

        // Riwayat penjualan via gapoktan untuk petani ini, beserta total hasil
        // bersih yang diterima (setelah dipotong komisi gapoktan). Diambil dari
        // gapoktan_disbursements; satu disbursement = satu penjualan via gapoktan.
        $gapoktanDisbursements = GapoktanDisbursement::query()
            ->where('petani_id', $user->id)
            ->with(['gapoktan', 'transaction.customerOrder.product'])
            ->latest()
            ->limit(5)
            ->get();

        $gapoktanTotals = GapoktanDisbursement::query()
            ->where('gapoktan_disbursements.petani_id', $user->id)
            ->where('gapoktan_disbursements.status', GapoktanDisbursement::STATUS_COMPLETED)
            ->join('gapoktan_transactions', 'gapoktan_disbursements.gapoktan_transaction_id', '=', 'gapoktan_transactions.id')
            ->selectRaw('coalesce(sum(gapoktan_disbursements.amount), 0) as net')
            ->selectRaw('coalesce(sum(gapoktan_transactions.komisi_amount), 0) as komisi')
            ->selectRaw('coalesce(sum(gapoktan_transactions.gross_amount), 0) as gross')
            ->selectRaw('count(*) as cnt')
            ->first();

        // Tren harga pasar untuk kategori yang dijual petani ini (data platform).
        $petaniCategories = Product::query()
            ->where('user_id', $user->id)
            ->distinct()
            ->pluck('kategori')
            ->filter()
            ->values()
            ->all();

        $priceTrends = collect($predictor->priceTrendForCategories($petaniCategories, 6))
            ->filter(fn ($trend) => $trend['has_data'])
            ->values();

        return view('dashboard.petani', [
            'user' => $user,
            'priceTrends' => $priceTrends,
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
            'gapoktanDisbursements' => $gapoktanDisbursements,
            'gapoktanNetTotal' => (float) ($gapoktanTotals->net ?? 0),
            'gapoktanKomisiTotal' => (float) ($gapoktanTotals->komisi ?? 0),
            // Take-home toko: omzet kotor (mandiri + gapoktan) dikurangi komisi
            // gapoktan. Penjualan mandiri tidak terpotong, gapoktan terpotong.
            'pendapatanBersihToko' => $totalRevenue - (float) ($gapoktanTotals->komisi ?? 0),
            'gapoktanGrossTotal' => (float) ($gapoktanTotals->gross ?? 0),
            'gapoktanSalesCount' => (int) ($gapoktanTotals->cnt ?? 0),
        ]);
    }
}
