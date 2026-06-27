<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Throwable;

class MidtransController extends Controller
{
    public function pay(CustomerOrder $order, MidtransService $midtrans): View|RedirectResponse
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        if ($order->payment_status === CustomerOrder::PAYMENT_STATUS_PAID) {
            return redirect()
                ->route('customer.orders.status', $order)
                ->with('status', 'Pesanan ini sudah dibayar.');
        }

        if (blank($order->snap_token)) {
            $order->snap_token = $midtrans->createSnapToken($order);
            $order->save();
        }

        return view('customer.pay', [
            'order' => $order,
            'clientKey' => config('services.midtrans.client_key'),
            'isProduction' => (bool) config('services.midtrans.is_production'),
        ]);
    }

    public function status(CustomerOrder $order, MidtransService $midtrans): View
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        // Auto-sync from Midtrans on load so the status can settle to "paid"
        // without depending on the webhook (which needs a public URL/ngrok).
        if ($order->payment_status === CustomerOrder::PAYMENT_STATUS_PENDING && filled($order->snap_token)) {
            try {
                $midtrans->syncStatusFromMidtrans($order);
            } catch (Throwable $exception) {
                if ((int) $exception->getCode() !== 404) {
                    report($exception);
                }
            }
        }

        return view('customer.order-status', ['order' => $order->refresh()]);
    }

    /**
     * Lightweight JSON endpoint for the status page to poll without reloading.
     * Re-syncs with Midtrans, then reports whether the payment has settled.
     */
    public function statusJson(CustomerOrder $order, MidtransService $midtrans): JsonResponse
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        if ($order->payment_status === CustomerOrder::PAYMENT_STATUS_PENDING && filled($order->snap_token)) {
            try {
                $midtrans->syncStatusFromMidtrans($order);
            } catch (Throwable $exception) {
                if ((int) $exception->getCode() !== 404) {
                    report($exception);
                }
            }
        }

        $order->refresh();

        return response()->json([
            'payment_status' => $order->payment_status,
            'settled' => $order->payment_status !== CustomerOrder::PAYMENT_STATUS_PENDING,
        ]);
    }

    public function checkStatus(CustomerOrder $order, MidtransService $midtrans): RedirectResponse
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        try {
            $midtrans->syncStatusFromMidtrans($order);
        } catch (Throwable $exception) {
            if ((int) $exception->getCode() === 404) {
                return redirect()
                    ->route('customer.orders.status', $order)
                    ->with('status', 'Pesanan ini belum dibayar di Midtrans. Selesaikan pembayaran lewat tombol "Lanjutkan Pembayaran" terlebih dahulu.');
            }

            report($exception);

            return redirect()
                ->route('customer.orders.status', $order)
                ->with('status', 'Gagal mengecek status pembayaran ke Midtrans. Coba lagi sebentar.');
        }

        return redirect()
            ->route('customer.orders.status', $order)
            ->with('status', 'Status pembayaran sudah diperbarui.');
    }

    public function cancel(CustomerOrder $order, MidtransService $midtrans): RedirectResponse
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        if ($order->payment_status !== CustomerOrder::PAYMENT_STATUS_PENDING) {
            return redirect()
                ->route('customer.orders.status', $order)
                ->with('status', 'Pesanan ini tidak bisa dibatalkan.');
        }

        // Sinkronkan dulu ke Midtrans agar tidak membatalkan pesanan yang
        // ternyata sudah dibayar (mis. pembeli baru saja menyelesaikan Snap).
        if (filled($order->snap_token)) {
            try {
                $midtrans->syncStatusFromMidtrans($order);
            } catch (Throwable $exception) {
                if ((int) $exception->getCode() !== 404) {
                    report($exception);
                }
            }

            $order->refresh();
        }

        if ($order->payment_status !== CustomerOrder::PAYMENT_STATUS_PENDING) {
            $message = $order->payment_status === CustomerOrder::PAYMENT_STATUS_PAID
                ? 'Pembayaran sudah diterima, pesanan tidak bisa dibatalkan.'
                : 'Pesanan ini sudah ditutup sebelumnya.';

            return redirect()
                ->route('customer.orders.status', $order)
                ->with('status', $message);
        }

        $midtrans->cancelPendingOrder($order);

        return redirect()
            ->route('customer.orders.status', $order)
            ->with('status', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    public function callback(Request $request, MidtransService $midtrans): Response
    {
        $payload = $request->all();

        if (! $midtrans->isValidNotificationSignature($payload)) {
            return response('Invalid signature', 403);
        }

        $order = CustomerOrder::where('midtrans_order_id', $payload['order_id'] ?? null)->first();

        if (! $order) {
            return response('Order not found', 404);
        }

        $midtrans->applyTransactionStatus($order, $payload['transaction_status'], $payload['fraud_status'] ?? null);

        return response('OK', 200);
    }
}
