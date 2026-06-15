<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Product;
use Illuminate\View\View;

class PetaniDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $productCount = Product::where('user_id', $user->id)->count();

        $revenueRows = CustomerOrder::query()
            ->where('seller_id', $user->id)
            ->where('status', CustomerOrder::STATUS_CONFIRMED)
            ->selectRaw('sales_channel, sum(total_price) as revenue')
            ->groupBy('sales_channel')
            ->pluck('revenue', 'sales_channel');

        $revenueByChannel = [
            Product::SALES_CHANNEL_MANDIRI => (float) ($revenueRows[Product::SALES_CHANNEL_MANDIRI] ?? 0),
            Product::SALES_CHANNEL_GAPOKTAN => (float) ($revenueRows[Product::SALES_CHANNEL_GAPOKTAN] ?? 0),
        ];
        $totalRevenue = array_sum($revenueByChannel);
        $maxRevenue = max($revenueByChannel) ?: 1;

        return view('dashboard.petani', [
            'user' => $user,
            'productCount' => $productCount,
            'revenueByChannel' => $revenueByChannel,
            'totalRevenue' => $totalRevenue,
            'maxRevenue' => $maxRevenue,
        ]);
    }
}
