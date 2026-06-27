<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            // Penugasan kurir/ekspedisi oleh pengurus gapoktan untuk order
            // produk channel gapoktan. 'internal' = kurir orang (nama + HP),
            // 'ekspedisi' = jasa kirim (nama + no. resi).
            if (! Schema::hasColumn('customer_orders', 'gapoktan_courier_type')) {
                $table->string('gapoktan_courier_type', 20)->nullable()->after('shipping_service');
            }
            if (! Schema::hasColumn('customer_orders', 'gapoktan_courier_name')) {
                $table->string('gapoktan_courier_name')->nullable()->after('gapoktan_courier_type');
            }
            if (! Schema::hasColumn('customer_orders', 'gapoktan_courier_phone')) {
                $table->string('gapoktan_courier_phone', 30)->nullable()->after('gapoktan_courier_name');
            }
            if (! Schema::hasColumn('customer_orders', 'gapoktan_tracking_number')) {
                $table->string('gapoktan_tracking_number', 100)->nullable()->after('gapoktan_courier_phone');
            }
            if (! Schema::hasColumn('customer_orders', 'gapoktan_assigned_by')) {
                $table->foreignId('gapoktan_assigned_by')->nullable()->after('gapoktan_tracking_number')
                    ->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('customer_orders', 'gapoktan_assigned_at')) {
                $table->timestamp('gapoktan_assigned_at')->nullable()->after('gapoktan_assigned_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            if (Schema::hasColumn('customer_orders', 'gapoktan_assigned_by')) {
                $table->dropConstrainedForeignId('gapoktan_assigned_by');
            }

            foreach ([
                'gapoktan_courier_type',
                'gapoktan_courier_name',
                'gapoktan_courier_phone',
                'gapoktan_tracking_number',
                'gapoktan_assigned_at',
            ] as $column) {
                if (Schema::hasColumn('customer_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
