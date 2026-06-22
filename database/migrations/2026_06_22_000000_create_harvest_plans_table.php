<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('harvest_plans')) {
            return;
        }

        Schema::create('harvest_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('gapoktan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('komoditas');
            $table->decimal('luas_lahan_m2', 10, 2);
            $table->date('estimasi_tanggal_panen');
            $table->decimal('estimasi_volume_kg', 12, 2);
            $table->decimal('volume_aktual_kg', 12, 2)->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('rencana');
            $table->text('catatan')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['user_id', 'estimasi_tanggal_panen']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_plans');
    }
};
