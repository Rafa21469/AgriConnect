<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gapoktan_disbursements')) {
            return;
        }

        Schema::create('gapoktan_disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gapoktan_id')->constrained('gapoktans')->cascadeOnDelete();
            $table->foreignId('gapoktan_transaction_id')->constrained('gapoktan_transactions')->cascadeOnDelete();
            // Petani penerima hasil = pemilik produk (users.id). Memakai nama
            // petani_id sesuai spesifikasi, mengarah ke tabel users.
            $table->foreignId('petani_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('completed');
            $table->timestamps();

            $table->index(['petani_id', 'status']);
            $table->index('gapoktan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gapoktan_disbursements');
    }
};
