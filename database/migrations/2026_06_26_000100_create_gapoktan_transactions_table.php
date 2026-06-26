<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gapoktan_transactions')) {
            return;
        }

        Schema::create('gapoktan_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gapoktan_id')->constrained('gapoktans')->cascadeOnDelete();
            // Referensi ke pesanan customer yang sudah ada (1 transaksi komisi per order).
            $table->foreignId('customer_order_id')->unique()->constrained('customer_orders')->cascadeOnDelete();
            $table->decimal('gross_amount', 15, 2);
            // Snapshot persen komisi saat transaksi, supaya histori tetap akurat
            // walau admin mengubah komisi global di kemudian hari.
            $table->decimal('komisi_persen', 5, 2);
            $table->decimal('komisi_amount', 15, 2);
            $table->timestamps();

            $table->index('gapoktan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gapoktan_transactions');
    }
};
