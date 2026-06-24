<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\CustomerOrder;
use App\Models\GapoktanMember;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = (bool) config('services.midtrans.is_3ds');
    }

    public function createSnapToken(CustomerOrder $order): string
    {
        $adminFee = (int) round((float) $order->admin_fee);

        // Midtrans requires sum(item_details.price * quantity) == gross_amount,
        // so the admin fee is sent as its own line item alongside the product.
        $itemDetails = [[
            'id' => (string) $order->product_id,
            'price' => (int) round((float) $order->unit_price),
            'quantity' => $order->quantity,
            'name' => substr($order->product->nama_produk, 0, 50),
        ]];

        if ($adminFee > 0) {
            $itemDetails[] = [
                'id' => 'ADMIN-FEE',
                'price' => $adminFee,
                'quantity' => 1,
                'name' => 'Biaya Layanan (' . (int) round(CustomerOrder::ADMIN_FEE_RATE * 100) . '%)',
            ];
        }

        $shippingCost = (int) round((float) $order->shipping_cost);

        if ($shippingCost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $shippingCost,
                'quantity' => 1,
                'name' => 'Ongkos Kirim' . ($order->shipping_method ? ' (' . substr($order->shipping_method, 0, 35) . ')' : ''),
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id,
                'gross_amount' => (int) round((float) $order->grand_total),
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'phone' => $order->recipient_phone,
                'email' => $order->customer->email,
            ],
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('customer.orders.status', $order),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Verify a webhook payload genuinely came from Midtrans, per their
     * recommended signature scheme: sha512(order_id+status_code+gross_amount+ServerKey).
     */
    public function isValidNotificationSignature(array $payload): bool
    {
        $expected = hash('sha512',
            ($payload['order_id'] ?? '')
            .($payload['status_code'] ?? '')
            .($payload['gross_amount'] ?? '')
            .config('services.midtrans.server_key')
        );

        return hash_equals($expected, $payload['signature_key'] ?? '');
    }

    /**
     * Ask Midtrans directly for the current transaction status, in case the
     * webhook notification never reached our callback endpoint.
     */
    public function syncStatusFromMidtrans(CustomerOrder $order): CustomerOrder
    {
        $result = Transaction::status($order->midtrans_order_id);

        $this->applyTransactionStatus($order, $result->transaction_status, $result->fraud_status ?? null);

        return $order;
    }

    public function applyTransactionStatus(CustomerOrder $order, string $transactionStatus, ?string $fraudStatus): void
    {
        $wasPaid = $order->payment_status === CustomerOrder::PAYMENT_STATUS_PAID;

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

            return;
        }

        $order->save();

        if (! $wasPaid && $order->payment_status === CustomerOrder::PAYMENT_STATUS_PAID) {
            $this->notifyOrderPaid($order);
        }
    }

    /**
     * Notify the product owner about the paid order, and — when the product was
     * sold through a gapoktan — also notify the other gapoktan members about the
     * income earned via the group.
     */
    private function notifyOrderPaid(CustomerOrder $order): void
    {
        $productName = $order->product->nama_produk ?? 'produk';

        AppNotification::record(
            $order->seller_id,
            AppNotification::TYPE_ORDER_PAID,
            'Pesanan baru #' . $order->id,
            $order->quantity . 'x ' . $productName . ' telah dibayar pembeli.',
            route('petani.orders.show', $order),
        );

        if ($order->sales_channel !== Product::SALES_CHANNEL_GAPOKTAN || blank($order->gapoktan_id)) {
            return;
        }

        $gapoktanName = $order->gapoktan->nama_gapoktan ?? 'gapoktan';

        $memberUserIds = GapoktanMember::query()
            ->where('gapoktan_id', $order->gapoktan_id)
            ->where('user_id', '!=', $order->seller_id)
            ->pluck('user_id');

        foreach ($memberUserIds as $userId) {
            AppNotification::record(
                $userId,
                AppNotification::TYPE_GAPOKTAN_SALE,
                'Pendapatan gapoktan dari pesanan #' . $order->id,
                $order->quantity . 'x ' . $productName . ' terjual melalui ' . $gapoktanName . '.',
                route('petani.gapoktan.show', $order->gapoktan_id),
            );
        }
    }
}
