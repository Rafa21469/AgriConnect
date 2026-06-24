<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ongkos kirim. `shipping_cost` ditambahkan ke `grand_total` (yang dibayar
     * customer) tetapi BUKAN bagian dari `total_price` (pendapatan petani) atau
     * `admin_fee` (pendapatan platform) — ongkir milik kurir. Kurir & layanan
     * yang dipilih disimpan agar bisa ditampilkan ulang di riwayat pesanan.
     */
    public function up(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('customer_orders', 'shipping_courier')) {
                $table->string('shipping_courier', 30)->nullable()->after('shipping_method');
            }

            if (! Schema::hasColumn('customer_orders', 'shipping_service')) {
                $table->string('shipping_service', 30)->nullable()->after('shipping_courier');
            }

            if (! Schema::hasColumn('customer_orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 15, 2)->default(0)->after('admin_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            foreach (['shipping_courier', 'shipping_service', 'shipping_cost'] as $column) {
                if (Schema::hasColumn('customer_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
