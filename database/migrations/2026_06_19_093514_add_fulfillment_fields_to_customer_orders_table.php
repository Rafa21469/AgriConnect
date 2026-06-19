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
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->string('fulfillment_status')->default('pending')->after('status');
            $table->timestamp('processed_at')->nullable()->after('paid_at');
            $table->timestamp('shipped_at')->nullable()->after('processed_at');
            $table->timestamp('completed_at')->nullable()->after('shipped_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->dropColumn(['fulfillment_status', 'processed_at', 'shipped_at', 'completed_at']);
        });
    }
};
