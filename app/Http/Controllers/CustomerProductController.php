<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\CustomerOrder;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\ShippingCalculator;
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
            'kategori' => $request->query('kategori'),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'channel' => $request->query('channel'),
            'sort' => $request->query('sort', 'latest'),
        ];

        $products = Product::query()
            ->with(['user', 'gapoktan'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', Product::STATUS_PUBLISHED)
            ->where('stok', '>', 0)
            ->when($filters['q'] !== '', function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('nama_produk', 'like', '%' . $filters['q'] . '%')
                        ->orWhere('deskripsi', 'like', '%' . $filters['q'] . '%');
                });
            })
            ->when(array_key_exists($filters['kategori'] ?? '', Product::CATEGORIES),
                fn ($query) => $query->where('kategori', $filters['kategori']))
            ->when(is_numeric($filters['min_price']), fn ($query) => $query->where('harga', '>=', (float) $filters['min_price']))
            ->when(is_numeric($filters['max_price']), fn ($query) => $query->where('harga', '<=', (float) $filters['max_price']))
            ->when(in_array($filters['channel'], [Product::SALES_CHANNEL_MANDIRI, Product::SALES_CHANNEL_GAPOKTAN], true),
                fn ($query) => $query->where('sales_channel', $filters['channel']))
            ->when($filters['sort'] === 'price_asc', fn ($query) => $query->orderBy('harga'))
            ->when($filters['sort'] === 'price_desc', fn ($query) => $query->orderByDesc('harga'))
            ->when(! in_array($filters['sort'], ['price_asc', 'price_desc'], true), fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        $favoritedIds = $request->user()
            ->favoriteProducts()
            ->whereIn('products.id', $products->pluck('id'))
            ->pluck('products.id')
            ->all();

        return view('customer.products', compact('products', 'filters', 'favoritedIds'));
    }

    public function orders(Request $request): View
    {
        $filter = $request->query('status');

        $orders = CustomerOrder::query()
            ->where('customer_id', auth()->id())
            ->when($filter === 'pending', fn ($q) => $q->where('payment_status', CustomerOrder::PAYMENT_STATUS_PENDING))
            ->when($filter === 'paid', fn ($q) => $q->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID))
            ->when($filter === 'failed', fn ($q) => $q->whereIn('payment_status', [
                CustomerOrder::PAYMENT_STATUS_FAILED,
                CustomerOrder::PAYMENT_STATUS_EXPIRED,
            ]))
            ->with(['product', 'seller'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = CustomerOrder::query()
            ->where('customer_id', auth()->id())
            ->selectRaw('payment_status, count(*) as total')
            ->groupBy('payment_status')
            ->pluck('total', 'payment_status');

        return view('customer.orders', compact('orders', 'filter', 'counts'));
    }

    public function checkout(Request $request, Product $product, ShippingCalculator $shipping): View
    {
        $this->abortIfUnavailable($product);

        $product->load(['user', 'gapoktan', 'reviews.customer']);
        $product->loadAvg('reviews', 'rating')->loadCount('reviews');

        $quantity = (int) $request->integer('jumlah', 1);
        $quantity = max(1, min($quantity, $product->stok));
        $subtotal = (float) $product->harga * $quantity;
        $serviceFee = CustomerOrder::calculateAdminFee($subtotal);

        // Ongkir dihitung dari lokasi petani (asal) ke lokasi pembeli (tujuan)
        // berdasarkan total berat pesanan. Opsi termurah dipilih sebagai default.
        $buyer = $request->user();
        $totalWeight = (int) ($product->berat_gram ?: 1000) * $quantity;
        $shippingOptions = $shipping->options($product->user, $buyer, $totalWeight);
        $defaultShippingCost = $shippingOptions[0]['cost'] ?? 0;

        $total = $subtotal + $serviceFee + $defaultShippingCost;

        return view('customer.checkout', [
            'product' => $product,
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'serviceFee' => $serviceFee,
            'shippingOptions' => $shippingOptions,
            'totalWeight' => $totalWeight,
            'total' => $total,
            'user' => $buyer,
        ]);
    }

    public function confirmCheckout(Request $request, Product $product, ShippingCalculator $shipping): RedirectResponse
    {
        $this->abortIfUnavailable($product);

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:' . $product->stok],
            'nama_penerima' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'kurir' => ['required', 'string', 'max:50'],
            'metode_pembayaran' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // Pisahkan kode "courier:service" lalu pastikan opsi pengiriman sah.
        [$courier, $service] = array_pad(explode(':', $validated['kurir'], 2), 2, '');

        if (! $shipping->isValidOption($courier, $service)) {
            throw ValidationException::withMessages([
                'kurir' => 'Opsi pengiriman yang dipilih tidak valid.',
            ]);
        }

        $order = DB::transaction(function () use ($product, $request, $validated, $shipping, $courier, $service) {
            $lockedProduct = Product::query()
                ->whereKey($product->id)
                ->with('user')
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
            $subtotal = $unitPrice * $quantity;
            $adminFee = CustomerOrder::calculateAdminFee($subtotal);

            // Ongkir dihitung ulang di server (tidak mempercayai nominal dari
            // klien) berdasarkan berat pesanan serta kurir & layanan terpilih.
            $totalWeight = (int) ($lockedProduct->berat_gram ?: 1000) * $quantity;
            $quote = $shipping->quote($lockedProduct->user, $request->user(), $totalWeight, $courier, $service);
            $shippingCost = $quote['cost'];
            $shippingLabel = $shipping->courierLabel($courier) . ' - ' . $shipping->serviceLabel($courier, $service);

            $order = CustomerOrder::create([
                'customer_id' => $request->user()->id,
                'product_id' => $lockedProduct->id,
                'seller_id' => $lockedProduct->user_id,
                'gapoktan_id' => $lockedProduct->gapoktan_id,
                'sales_channel' => $lockedProduct->sales_channel,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $subtotal,
                'admin_fee' => $adminFee,
                'shipping_cost' => $shippingCost,
                'grand_total' => $subtotal + $adminFee + $shippingCost,
                'recipient_name' => $validated['nama_penerima'],
                'recipient_phone' => $validated['no_hp'] ?? null,
                'shipping_address' => $validated['alamat_pengiriman'],
                'shipping_method' => $shippingLabel,
                'shipping_courier' => $courier,
                'shipping_service' => $service,
                'payment_method' => $validated['metode_pembayaran'],
                'note' => $validated['catatan'] ?? null,
                'status' => CustomerOrder::STATUS_PENDING_PAYMENT,
                'payment_status' => CustomerOrder::PAYMENT_STATUS_PENDING,
            ]);

            $order->midtrans_order_id = 'ORDER-' . $order->id . '-' . now()->timestamp;
            $order->save();

            $remainingStock = $lockedProduct->stok - $quantity;
            $lockedProduct->decrement('stok', $quantity);

            // Beri tahu petani pemilik produk jika stok habis terjual.
            if ($remainingStock <= 0) {
                AppNotification::record(
                    $lockedProduct->user_id,
                    AppNotification::TYPE_PRODUCT_OUT_OF_STOCK,
                    'Stok habis: ' . $lockedProduct->nama_produk,
                    'Produk Anda telah terjual habis oleh pembeli. Perbarui stok agar bisa kembali tampil di marketplace.',
                    route('petani.products.edit', $lockedProduct),
                );
            }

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

    public function storeReview(Request $request, CustomerOrder $order): RedirectResponse
    {
        abort_unless($order->customer_id === auth()->id(), 403);
        abort_unless($order->fulfillment_status === CustomerOrder::FULFILLMENT_COMPLETED, 422, 'Pesanan belum selesai.');
        abort_if($order->review()->exists(), 422, 'Pesanan ini sudah diulas.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        ProductReview::create([
            'product_id' => $order->product_id,
            'customer_id' => $order->customer_id,
            'customer_order_id' => $order->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('customer.orders.status', $order)
            ->with('status', 'Terima kasih atas ulasan Anda!');
    }

    private function abortIfUnavailable(Product $product): void
    {
        abort_unless(
            $product->status === Product::STATUS_PUBLISHED && $product->stok > 0,
            404
        );
    }
}
