<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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

    public function checkout(Request $request, Product $product): View
    {
        $this->abortIfUnavailable($product);

        $product->load(['user', 'gapoktan']);

        $quantity = (int) $request->integer('jumlah', 1);
        $quantity = max(1, min($quantity, $product->stok));
        $subtotal = (float) $product->harga * $quantity;
        $serviceFee = 0;
        $total = $subtotal + $serviceFee;

        return view('customer.checkout', [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'serviceFee' => $serviceFee,
            'total' => $total,
            'user' => $request->user(),
        ]);
    }

    public function confirmCheckout(Request $request, Product $product): RedirectResponse
    {
        $this->abortIfUnavailable($product);

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:' . $product->stok],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'metode_pengiriman' => ['required', 'string', 'max:100'],
            'metode_pembayaran' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($product, $request, $validated) {
            $lockedProduct = Product::query()
                ->whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->abortIfUnavailable($lockedProduct);

            $quantity = (int) $validated['jumlah'];

            if ($quantity > $lockedProduct->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Jumlah pembelian melebihi stok yang tersedia.',
                ]);
            }

            $unitPrice = (float) $lockedProduct->harga;

            $order = CustomerOrder::create([
                'customer_id' => $request->user()->id,
                'product_id' => $lockedProduct->id,
                'seller_id' => $lockedProduct->user_id,
                'gapoktan_id' => $lockedProduct->gapoktan_id,
                'sales_channel' => $lockedProduct->sales_channel,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $unitPrice * $quantity,
                'recipient_name' => $validated['nama_penerima'],
                'recipient_phone' => $validated['no_hp'] ?? null,
                'shipping_address' => $validated['alamat_pengiriman'],
                'shipping_method' => $validated['metode_pengiriman'],
                'payment_method' => $validated['metode_pembayaran'],
                'note' => $validated['catatan'] ?? null,
                'status' => CustomerOrder::STATUS_CONFIRMED,
            ]);

            $lockedProduct->decrement('stok', $quantity);

            return $order;
        });

        $request->session()->put('checkout.last_order', [
            'order_id' => $order->id,
            'product_id' => $order->product_id,
            'product_name' => $product->nama_produk,
            'quantity' => $order->quantity,
            'total' => (float) $order->total_price,
            'confirmed_at' => now()->toDateTimeString(),
        ]);

        return redirect()
            ->route('customer.products.checkout', ['product' => $product, 'jumlah' => $order->quantity])
            ->with('status', 'Pesanan berhasil dikonfirmasi.');
    }

    private function abortIfUnavailable(Product $product): void
    {
        abort_unless(
            $product->status === Product::STATUS_PUBLISHED && $product->stok > 0,
            404
        );
    }
}
