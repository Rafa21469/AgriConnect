<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrder;
use App\Services\MidtransService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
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

    public function status(CustomerOrder $order): View
    {
        abort_unless($order->customer_id === auth()->id(), 403);

        return view('customer.order-status', ['order' => $order]);
    }

    public function callback(MidtransService $midtrans): Response
    {
        try {
            $notification = $midtrans->readNotification();
        } catch (Throwable $exception) {
            report($exception);

            return response('Invalid notification', 400);
        }

        $order = CustomerOrder::where('midtrans_order_id', $notification->order_id)->first();

        if (! $order) {
            return response('Order not found', 404);
        }

        $transactionStatus = $notification->transaction_status;
        $fraudStatus = $notification->fraud_status;

        $wasAlreadyClosed = in_array($order->payment_status, [
            CustomerOrder::PAYMENT_STATUS_FAILED,
            CustomerOrder::PAYMENT_STATUS_EXPIRED,
        ], true);

        if ($transactionStatus === 'capture') {
            $order->payment_status = $fraudStatus === 'challenge'
                ? CustomerOrder::PAYMENT_STATUS_PENDING
                : CustomerOrder::PAYMENT_STATUS_PAID;
        } elseif ($transactionStatus === 'settlement') {
            $order->payment_status = CustomerOrder::PAYMENT_STATUS_PAID;
        } elseif (in_array($transactionStatus, ['cancel', 'deny'], true)) {
            $order->payment_status = CustomerOrder::PAYMENT_STATUS_FAILED;
            $order->status = CustomerOrder::STATUS_CANCELLED;
        } elseif ($transactionStatus === 'expire') {
            $order->payment_status = CustomerOrder::PAYMENT_STATUS_EXPIRED;
            $order->status = CustomerOrder::STATUS_CANCELLED;
        } elseif ($transactionStatus === 'pending') {
            $order->payment_status = CustomerOrder::PAYMENT_STATUS_PENDING;
        }

        if ($order->payment_status === CustomerOrder::PAYMENT_STATUS_PAID) {
            $order->status = CustomerOrder::STATUS_CONFIRMED;
            $order->paid_at = now();
        }

        $becameClosed = in_array($order->payment_status, [
            CustomerOrder::PAYMENT_STATUS_FAILED,
            CustomerOrder::PAYMENT_STATUS_EXPIRED,
        ], true);

        if ($becameClosed && ! $wasAlreadyClosed) {
            DB::transaction(function () use ($order) {
                $order->product()->lockForUpdate()->increment('stok', $order->quantity);
                $order->save();
            });

            return response('OK', 200);
        }

        $order->save();

        return response('OK', 200);
    }
}
