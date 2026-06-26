<?php

use App\Models\CustomerOrder;
use App\Models\Gapoktan;
use App\Models\GapoktanDisbursement;
use App\Models\GapoktanMember;
use App\Models\GapoktanTransaction;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\User;
use App\Services\MidtransService;

/**
 * Membuat satu pesanan gapoktan siap-bayar (status pending) beserta petani,
 * customer, gapoktan, dan produknya. $overrides menimpa kolom CustomerOrder.
 */
function makeGapoktanOrder(array $overrides = []): CustomerOrder
{
    $petani = User::factory()->create(['role' => 'petani']);
    $customer = User::factory()->create(['role' => 'customer']);

    $gapoktan = Gapoktan::create([
        'ketua_id' => $petani->id,
        'nama_gapoktan' => 'Gapoktan Uji',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $petani->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $product = Product::create([
        'user_id' => $petani->id,
        'gapoktan_id' => $gapoktan->id,
        'nama_produk' => 'Beras Gapoktan',
        'harga' => 100000,
        'stok' => 10,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'status' => Product::STATUS_PUBLISHED,
    ]);

    return CustomerOrder::create(array_merge([
        'customer_id' => $customer->id,
        'product_id' => $product->id,
        'seller_id' => $petani->id,
        'gapoktan_id' => $gapoktan->id,
        'sales_channel' => Product::SALES_CHANNEL_GAPOKTAN,
        'quantity' => 1,
        'unit_price' => 100000,
        'total_price' => 100000,
        'admin_fee' => 3000,
        'shipping_cost' => 0,
        'grand_total' => 103000,
        'recipient_name' => 'Customer Uji',
        'shipping_address' => '-',
        'shipping_method' => '-',
        'payment_method' => 'qris',
        'status' => CustomerOrder::STATUS_PENDING_PAYMENT,
        'payment_status' => CustomerOrder::PAYMENT_STATUS_PENDING,
        'midtrans_order_id' => 'TEST-' . uniqid(),
    ], $overrides));
}

it('records gapoktan commission and disburses the net to the seller on payment', function () {
    PlatformSetting::set(PlatformSetting::KEY_GAPOKTAN_KOMISI_PERSEN, '10');
    $order = makeGapoktanOrder();

    app(MidtransService::class)->applyTransactionStatus($order, 'settlement', null);

    $trx = GapoktanTransaction::where('customer_order_id', $order->id)->first();

    expect($trx)->not->toBeNull()
        ->and((float) $trx->gross_amount)->toBe(100000.0)
        ->and((float) $trx->komisi_persen)->toBe(10.0)
        ->and((float) $trx->komisi_amount)->toBe(10000.0);

    $disbursement = GapoktanDisbursement::where('gapoktan_transaction_id', $trx->id)->first();

    expect($disbursement)->not->toBeNull()
        ->and($disbursement->petani_id)->toBe($order->seller_id)
        ->and((float) $disbursement->amount)->toBe(90000.0)
        ->and($disbursement->status)->toBe(GapoktanDisbursement::STATUS_COMPLETED);
});

it('does not double-record settlement when payment status is applied repeatedly', function () {
    $order = makeGapoktanOrder();
    $service = app(MidtransService::class);

    $service->applyTransactionStatus($order, 'settlement', null);
    $service->applyTransactionStatus($order->fresh(), 'settlement', null);

    expect(GapoktanTransaction::where('customer_order_id', $order->id)->count())->toBe(1)
        ->and(GapoktanDisbursement::count())->toBe(1);
});

it('does not record gapoktan settlement for self-managed (mandiri) orders', function () {
    $order = makeGapoktanOrder([
        'sales_channel' => Product::SALES_CHANNEL_MANDIRI,
        'gapoktan_id' => null,
    ]);

    app(MidtransService::class)->applyTransactionStatus($order, 'settlement', null);

    expect(GapoktanTransaction::count())->toBe(0)
        ->and(GapoktanDisbursement::count())->toBe(0);
});

it('reverses commission and disbursement when a paid order is refunded', function () {
    $order = makeGapoktanOrder();
    $service = app(MidtransService::class);

    $service->applyTransactionStatus($order, 'settlement', null);
    expect(GapoktanTransaction::count())->toBe(1);

    $service->applyTransactionStatus($order->fresh(), 'refund', null);

    expect(GapoktanTransaction::count())->toBe(0)
        ->and(GapoktanDisbursement::count())->toBe(0)
        ->and($order->fresh()->payment_status)->toBe(CustomerOrder::PAYMENT_STATUS_FAILED);
});

it('keeps reversal idempotent when a refund notification arrives more than once', function () {
    $order = makeGapoktanOrder();
    $service = app(MidtransService::class);

    $service->applyTransactionStatus($order, 'settlement', null);
    $service->applyTransactionStatus($order->fresh(), 'refund', null);
    $service->applyTransactionStatus($order->fresh(), 'refund', null);

    expect(GapoktanTransaction::count())->toBe(0)
        ->and(GapoktanDisbursement::count())->toBe(0);
});

it('snapshots the commission percent at settlement time', function () {
    PlatformSetting::set(PlatformSetting::KEY_GAPOKTAN_KOMISI_PERSEN, '5');
    $order = makeGapoktanOrder();

    app(MidtransService::class)->applyTransactionStatus($order, 'settlement', null);

    // Komisi global diubah setelah transaksi tercatat.
    PlatformSetting::set(PlatformSetting::KEY_GAPOKTAN_KOMISI_PERSEN, '20');

    $trx = GapoktanTransaction::where('customer_order_id', $order->id)->first();

    expect((float) $trx->komisi_persen)->toBe(5.0)
        ->and((float) $trx->komisi_amount)->toBe(5000.0);
});
