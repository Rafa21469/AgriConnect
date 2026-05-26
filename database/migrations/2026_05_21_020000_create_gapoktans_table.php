<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gapoktans')) {
            return;
        }

        Schema::create('gapoktans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ketua_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_gapoktan');
            $table->text('deskripsi')->nullable();
            $table->string('provinsi');
            $table->string('kabupaten_kota');
            $table->string('kecamatan');
            $table->string('desa');
            $table->timestamps();

            $table->index(['ketua_id', 'nama_gapoktan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gapoktans');
    }
};
