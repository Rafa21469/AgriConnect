<?php

use App\Models\CustomerOrder;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('customer_orders')) {
            return;
        }

        Schema::create('customer_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('gapoktan_id')->nullable()->constrained('gapoktans')->nullOnDelete();
            $table->string('sales_channel')->default(Product::SALES_CHANNEL_MANDIRI);
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->string('recipient_name');
            $table->string('recipient_phone', 30)->nullable();
            $table->text('shipping_address');
            $table->string('shipping_method');
            $table->string('payment_method');
            $table->text('note')->nullable();
            $table->string('status')->default(CustomerOrder::STATUS_CONFIRMED);
            $table->timestamps();

            $table->index(['seller_id', 'sales_channel']);
            $table->index(['customer_id', 'status']);
            $table->index(['product_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_orders');
    }
};
