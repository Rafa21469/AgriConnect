<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('platform_settings')) {
            Schema::create('platform_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        // Komisi gapoktan global default (persen). Bisa diubah admin via Filament.
        DB::table('platform_settings')->updateOrInsert(
            ['key' => 'gapoktan_komisi_persen'],
            ['value' => '5', 'updated_at' => now(), 'created_at' => now()],
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
