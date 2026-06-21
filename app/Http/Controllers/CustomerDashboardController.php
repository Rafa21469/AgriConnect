<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $paidOrders = CustomerOrder::query()
            ->where('customer_id', $user->id)
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID);

        $totalSpending = (float) (clone $paidOrders)->sum('grand_total');
        $paidOrdersCount = (clone $paidOrders)->count();
        $favoritesCount = $user->favoriteProducts()->count();

        $recentOrders = CustomerOrder::query()
            ->where('customer_id', $user->id)
            ->with('product')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.customer', [
            'user' => $user,
            'totalSpending' => $totalSpending,
            'paidOrdersCount' => $paidOrdersCount,
            'favoritesCount' => $favoritesCount,
            'recentOrders' => $recentOrders,
        ]);
    }
}
