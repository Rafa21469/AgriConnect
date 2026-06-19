<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\CustomerOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetaniOrderController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('status');

        $orders = CustomerOrder::query()
            ->where('seller_id', auth()->id())
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->when(
                in_array($filter, [
                    CustomerOrder::FULFILLMENT_PENDING,
                    CustomerOrder::FULFILLMENT_PROCESSING,
                    CustomerOrder::FULFILLMENT_SHIPPED,
                    CustomerOrder::FULFILLMENT_COMPLETED,
                ], true),
                fn ($query) => $query->where('fulfillment_status', $filter)
            )
            ->with(['customer', 'product'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = CustomerOrder::query()
            ->where('seller_id', auth()->id())
            ->where('payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->selectRaw('fulfillment_status, count(*) as total')
            ->groupBy('fulfillment_status')
            ->pluck('total', 'fulfillment_status');

        return view('petani.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'filter' => $filter,
        ]);
    }

    public function show(CustomerOrder $order): View
    {
        $this->authorizeSeller($order);

        $order->load(['customer', 'product', 'gapoktan']);

        return view('petani.orders.show', ['order' => $order]);
    }

    public function process(CustomerOrder $order): RedirectResponse
    {
        $this->authorizeSeller($order);

        abort_unless($order->fulfillment_status === CustomerOrder::FULFILLMENT_PENDING, 422, 'Pesanan tidak bisa diproses.');

        $order->update([
            'fulfillment_status' => CustomerOrder::FULFILLMENT_PROCESSING,
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Pesanan ditandai sedang diproses.');
    }

    public function ship(CustomerOrder $order): RedirectResponse
    {
        $this->authorizeSeller($order);

        abort_unless($order->fulfillment_status === CustomerOrder::FULFILLMENT_PROCESSING, 422, 'Pesanan harus diproses terlebih dahulu.');

        $order->update([
            'fulfillment_status' => CustomerOrder::FULFILLMENT_SHIPPED,
            'shipped_at' => now(),
        ]);

        AppNotification::record(
            $order->customer_id,
            AppNotification::TYPE_ORDER_SHIPPED,
            'Pesanan #' . $order->id . ' dikirim',
            'Penjual telah mengirim pesananmu. Konfirmasi setelah barang diterima.',
            route('customer.orders.status', $order),
        );

        return back()->with('success', 'Pesanan ditandai sudah dikirim.');
    }

    private function authorizeSeller(CustomerOrder $order): void
    {
        abort_unless($order->seller_id === auth()->id() && $order->isPaid(), 403);
    }
}
