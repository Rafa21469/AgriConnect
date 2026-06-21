<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->favoriteProducts()
            ->with(['user', 'gapoktan'])
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('customer.favorites', compact('products'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $result = $request->user()->favoriteProducts()->toggle($product->id);

        $added = ! empty($result['attached']);

        return back()->with('success', $added
            ? 'Produk ditambahkan ke favorit.'
            : 'Produk dihapus dari favorit.');
    }
}
