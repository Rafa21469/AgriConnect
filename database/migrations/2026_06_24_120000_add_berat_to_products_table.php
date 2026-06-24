<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Berat satuan produk dalam gram. Dipakai untuk menghitung ongkos kirim
     * (ongkir dihitung per kilogram, dibulatkan ke atas). Default 1.000 gram
     * (1 kg) agar produk lama tetap punya nilai berat yang masuk akal.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'berat_gram')) {
                $table->unsignedInteger('berat_gram')->default(1000)->after('stok');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'berat_gram')) {
                $table->dropColumn('berat_gram');
            }
        });
    }
};
