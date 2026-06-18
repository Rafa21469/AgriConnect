<?php

namespace App\Services;

use App\Models\CustomerOrder;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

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
        $params = [
            'transaction_details' => [
                'order_id' => $order->midtrans_order_id,
                'gross_amount' => (int) round((float) $order->total_price),
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'phone' => $order->recipient_phone,
                'email' => $order->customer->email,
            ],
            'item_details' => [[
                'id' => (string) $order->product_id,
                'price' => (int) round((float) $order->unit_price),
                'quantity' => $order->quantity,
                'name' => substr($order->product->nama_produk, 0, 50),
            ]],
        ];

        return Snap::getSnapToken($params);
    }

    public function readNotification(): Notification
    {
        return new Notification();
    }
}
