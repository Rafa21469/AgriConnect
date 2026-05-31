<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'provinsi')) {
                $table->string('provinsi', 100)->nullable();
            }

            if (! Schema::hasColumn('users', 'kabupaten_kota')) {
                $table->string('kabupaten_kota', 100)->nullable();
            }

            if (! Schema::hasColumn('users', 'kecamatan')) {
                $table->string('kecamatan', 100)->nullable();
            }

            if (! Schema::hasColumn('users', 'desa_kelurahan')) {
                $table->string('desa_kelurahan', 100)->nullable();
            }

            if (! Schema::hasColumn('users', 'alamat_lengkap')) {
                $table->text('alamat_lengkap')->nullable();
            }

            if (! Schema::hasColumn('users', 'kode_pos')) {
                $table->string('kode_pos', 10)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan', 'alamat_lengkap', 'kode_pos'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
