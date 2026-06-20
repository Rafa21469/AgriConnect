<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('status', Product::STATUS_PUBLISHED)
            ->with(['user', 'gapoktan'])
            ->get();

        $items = $products->map(function (Product $product) use ($cart) {
            $quantity = (int) ($cart[$product->id] ?? 1);

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => (float) $product->harga * $quantity,
            ];
        });

        $total = $items->sum('subtotal');

        return view('customer.cart', compact('items', 'total'));
    }

    public function add(Product $product): RedirectResponse
    {
        abort_unless($product->status === Product::STATUS_PUBLISHED && $product->stok > 0, 404);

        $cart = session('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + 1;
        session(['cart' => $cart]);

        return back()->with('success', 'Produk berhasil dimasukkan ke keranjang.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
