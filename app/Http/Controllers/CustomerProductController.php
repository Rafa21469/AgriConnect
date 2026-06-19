<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\CustomerOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'channel' => $request->query('channel'),
            'sort' => $request->query('sort', 'latest'),
        ];

        $products = Product::query()
            ->with(['user', 'gapoktan'])
            ->where('status', Product::STATUS_PUBLISHED)
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('nama_produk', 'like', '%' . $filters['q'] . '%')
                        ->orWhere('deskripsi', 'like', '%' . $filters['q'] . '%');
                });
            })
            ->when(is_numeric($filters['min_price']), fn ($query) => $query->where('harga', '>=', (float) $filters['min_price']))
            ->when(is_numeric($filters['max_price']), fn ($query) => $query->where('harga', '<=', (float) $filters['max_price']))
            ->when(in_array($filters['channel'], [Product::SALES_CHANNEL_MANDIRI, Product::SALES_CHANNEL_GAPOKTAN], true),
                fn ($query) => $query->where('sales_channel', $filters['channel']))
            ->when($filters['sort'] === 'price_asc', fn ($query) => $query->orderBy('harga'))
            ->when($filters['sort'] === 'price_desc', fn ($query) => $query->orderByDesc('harga'))
            ->when(! in_array($filters['sort'], ['price_asc', 'price_desc'], true), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('customer.products', compact('products', 'filters'));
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
                'status' => CustomerOrder::STATUS_PENDING_PAYMENT,
                'payment_status' => CustomerOrder::PAYMENT_STATUS_PENDING,
            ]);

            $order->midtrans_order_id = 'ORDER-' . $order->id . '-' . now()->timestamp;
            $order->save();

            $lockedProduct->decrement('stok', $quantity);

            return $order;
        });

        return redirect()->route('customer.orders.pay', $order);
    }

    public function completeOrder(CustomerOrder $order): RedirectResponse
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($order->fulfillment_status === CustomerOrder::FULFILLMENT_SHIPPED, 422, 'Pesanan belum dikirim.');

        $order->update([
            'fulfillment_status' => CustomerOrder::FULFILLMENT_COMPLETED,
            'completed_at' => now(),
        ]);

        AppNotification::record(
            $order->seller_id,
            AppNotification::TYPE_ORDER_COMPLETED,
            'Pesanan #' . $order->id . ' selesai',
            'Pembeli telah mengonfirmasi penerimaan pesanan.',
            route('petani.orders.show', $order),
        );

        return redirect()
            ->route('customer.orders.status', $order)
            ->with('status', 'Terima kasih! Pesanan telah dikonfirmasi diterima.');
    }

    private function abortIfUnavailable(Product $product): void
    {
        abort_unless(
            $product->status === Product::STATUS_PUBLISHED && $product->stok > 0,
            404
        );
    }
}
