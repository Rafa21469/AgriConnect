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
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'gapoktan_id')) {
                $table->foreignId('gapoktan_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained()
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('products', 'sales_channel')) {
                $table->string('sales_channel')
                    ->default('mandiri')
                    ->after('gambar');
            }

            if (! Schema::hasColumn('products', 'status')) {
                $table->string('status')
                    ->default('published')
                    ->after('sales_channel');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'gapoktan_id')) {
                $table->dropConstrainedForeignId('gapoktan_id');
            }

            if (Schema::hasColumn('products', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('products', 'sales_channel')) {
                $table->dropColumn('sales_channel');
            }
        });
    }
};
