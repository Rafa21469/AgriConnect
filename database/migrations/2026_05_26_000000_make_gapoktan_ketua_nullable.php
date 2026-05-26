<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('gapoktans')) {
            return;
        }

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->dropForeign(['ketua_id']);
        });

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->foreignId('ketua_id')->nullable()->change();
        });

        DB::table('gapoktans')
            ->whereNotNull('ketua_id')
            ->whereNotIn('ketua_id', DB::table('users')->select('id'))
            ->update(['ketua_id' => null]);

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->foreign('ketua_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('gapoktans')) {
            return;
        }

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->dropForeign(['ketua_id']);
        });

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->foreignId('ketua_id')->nullable(false)->change();
        });

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->foreign('ketua_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
