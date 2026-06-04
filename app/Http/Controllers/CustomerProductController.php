<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class CustomerProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with(['user', 'gapoktan'])
            ->where('status', Product::STATUS_PUBLISHED)
            ->latest()
            ->paginate(12);

        return view('customer.products', compact('products'));
    }
}
