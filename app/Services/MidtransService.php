<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\CustomerOrder;
use App\Models\GapoktanDisbursement;
use App\Models\GapoktanMember;
use App\Models\GapoktanTransaction;
use App\Models\PlatformSetting;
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

    /**
     * Batalkan pesanan yang masih menunggu pembayaran. Transaksi di Midtrans
     * ikut dibatalkan (best-effort) agar link Snap tidak bisa dibayar lagi,
     * lalu pesanan ditutup secara lokal lewat applyTransactionStatus('cancel')
     * yang sekaligus mengembalikan stok produk.
     *
     * Pemanggil wajib memastikan pesanan belum dibayar sebelum memanggil ini.
     */
    public function cancelPendingOrder(CustomerOrder $order): void
    {
        if (filled($order->midtrans_order_id)) {
            try {
                Transaction::cancel($order->midtrans_order_id);
            } catch (\Throwable $exception) {
                // 404 = transaksi belum pernah dibuat di Midtrans (pembeli belum
                // membuka halaman bayar). Aman diabaikan; cukup tutup lokal.
                if ((int) $exception->getCode() !== 404) {
                    report($exception);
                }
            }
        }

        $this->applyTransactionStatus($order, 'cancel', null);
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
        } elseif (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
            // Dana dikembalikan ke pembeli setelah pesanan sempat dibayar.
            // Tandai gagal & batal agar masuk jalur penutupan di bawah, yang
            // sekaligus membalik komisi & disbursement gapoktan terkait.
            $order->payment_status = CustomerOrder::PAYMENT_STATUS_FAILED;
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
            DB::transaction(function () use ($order, $wasPaid) {
                $order->product()->lockForUpdate()->increment('stok', $order->quantity);
                $order->save();

                // Jika pesanan sempat dibayar (mis. refund/charge-back), batalkan
                // pula komisi & hasil bersih gapoktan yang sudah tercatat agar kas
                // gapoktan dan dashboard petani kembali akurat.
                if ($wasPaid) {
                    $this->reverseGapoktanSettlement($order);
                }
            });

            return;
        }

        $order->save();

        if (! $wasPaid && $order->payment_status === CustomerOrder::PAYMENT_STATUS_PAID) {
            $this->notifyOrderPaid($order);
            $this->recordGapoktanSettlement($order);
        }
    }

    /**
     * Saat pesanan gapoktan baru dibayar: catat komisi gapoktan dan cairkan
     * hasil bersih ke petani pemilik produk secara otomatis.
     *
     * Idempotent: aman dipanggil dari webhook maupun polling status. Satu order
     * di skema ini = satu produk = satu petani (seller_id), sehingga komisi dan
     * disbursement-nya tunggal. Petani lain dalam gapoktan yang sama menjual
     * lewat order-nya masing-masing, yang menghasilkan catatan terpisah.
     */
    private function recordGapoktanSettlement(CustomerOrder $order): void
    {
        if ($order->sales_channel !== Product::SALES_CHANNEL_GAPOKTAN || blank($order->gapoktan_id)) {
            return;
        }

        // Diisi di dalam transaksi hanya saat disbursement baru dibuat, lalu
        // dipakai untuk memberi tahu petani SETELAH transaksi commit.
        $notify = null;

        DB::transaction(function () use ($order, &$notify) {
            // Kunci baris order supaya webhook & polling tidak memproses bersamaan.
            $lockedOrder = CustomerOrder::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->first();

            if (! $lockedOrder
                || $lockedOrder->sales_channel !== Product::SALES_CHANNEL_GAPOKTAN
                || blank($lockedOrder->gapoktan_id)) {
                return;
            }

            $komisiPersen = PlatformSetting::gapoktanKomisiPersen();

            // Dasar komisi = subtotal produk (total_price). admin_fee (3% milik
            // platform) dan ongkir (milik kurir) bukan hasil petani, jadi tidak
            // ikut dipotong komisi gapoktan.
            $grossAmount = round((float) $lockedOrder->total_price, 2);
            $komisiAmount = round($grossAmount * $komisiPersen / 100, 2);

            $transaction = GapoktanTransaction::firstOrCreate(
                ['customer_order_id' => $lockedOrder->id],
                [
                    'gapoktan_id' => $lockedOrder->gapoktan_id,
                    'gross_amount' => $grossAmount,
                    'komisi_persen' => $komisiPersen,
                    'komisi_amount' => $komisiAmount,
                ],
            );

            // Sudah pernah dicatat (mis. webhook duluan) → jangan dobel disburse.
            if (! $transaction->wasRecentlyCreated) {
                return;
            }

            GapoktanDisbursement::create([
                'gapoktan_id' => $lockedOrder->gapoktan_id,
                'gapoktan_transaction_id' => $transaction->id,
                'petani_id' => $lockedOrder->seller_id,
                'amount' => $grossAmount - $komisiAmount,
                'status' => GapoktanDisbursement::STATUS_COMPLETED,
            ]);

            $notify = [
                'petani_id' => $lockedOrder->seller_id,
                'order_id' => $lockedOrder->id,
                'quantity' => $lockedOrder->quantity,
                'product' => $lockedOrder->product->nama_produk ?? 'produk',
                'net' => $grossAmount - $komisiAmount,
                'komisi_persen' => $komisiPersen,
                'komisi_amount' => $komisiAmount,
            ];
        });

        if ($notify !== null) {
            $this->notifyGapoktanDisbursement($notify);
            $this->announceGapoktanSaleToGroup($order, $notify);
        }
    }

    /**
     * Umumkan penjualan via gapoktan ke grup chat gapoktan sebagai pesan sistem.
     * Hanya menampilkan komisi yang masuk ke KAS gapoktan (uang bersama) — bukan
     * hasil bersih pribadi petani, yang tetap privat di notifikasi personal.
     */
    private function announceGapoktanSaleToGroup(CustomerOrder $order, array $data): void
    {
        $gapoktan = $order->gapoktan;

        if ($gapoktan === null) {
            return;
        }

        $komisi = 'Rp ' . number_format($data['komisi_amount'], 0, ',', '.');

        $gapoktan->postSystemMessage(
            '💰 Penjualan baru via gapoktan: ' . $data['quantity'] . 'x ' . $data['product']
                . ' (pesanan #' . $data['order_id'] . '). Komisi ' . $komisi . ' masuk ke kas gapoktan.'
        );
    }

    /**
     * Memberi tahu petani pemilik produk bahwa hasil bersih penjualan gapoktan
     * (setelah dipotong komisi) telah dicairkan ke akun penjualannya.
     */
    private function notifyGapoktanDisbursement(array $data): void
    {
        $rupiah = 'Rp ' . number_format($data['net'], 0, ',', '.');
        $komisi = rtrim(rtrim(number_format($data['komisi_persen'], 2, ',', '.'), '0'), ',');

        AppNotification::record(
            $data['petani_id'],
            AppNotification::TYPE_GAPOKTAN_DISBURSEMENT,
            'Pencairan diterima: ' . $rupiah,
            $data['quantity'] . 'x ' . $data['product'] . ' (pesanan #' . $data['order_id']
                . ') terjual — hasil bersih ' . $rupiah . ' masuk setelah dipotong komisi gapoktan ' . $komisi . '%.',
            route('petani.gapoktan-sales.index'),
        );
    }

    /**
     * Membalik settlement gapoktan ketika pesanan yang sudah dibayar dikembalikan
     * (refund/charge-back). Menghapus catatan komisi; disbursement ikut terhapus
     * karena foreign key cascadeOnDelete. Aman dipanggil berulang (idempotent):
     * jika catatan sudah tidak ada, tidak melakukan apa-apa.
     *
     * Dipanggil dari dalam DB::transaction milik jalur penutupan pesanan.
     */
    private function reverseGapoktanSettlement(CustomerOrder $order): void
    {
        $transaction = GapoktanTransaction::query()
            ->where('customer_order_id', $order->getKey())
            ->lockForUpdate()
            ->first();

        $transaction?->delete();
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
