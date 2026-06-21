<?php

use App\Models\CustomerOrder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * `total_price` retains its meaning: the product subtotal that belongs to
     * the seller (petani). We add the platform's admin fee and the grand total
     * the customer actually pays as separate columns so seller revenue reports
     * stay correct while the customer is charged the fee on top.
     */
    public function up(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->decimal('admin_fee', 15, 2)->default(0)->after('total_price');
            $table->decimal('grand_total', 15, 2)->default(0)->after('admin_fee');
        });

        // Backfill existing rows so the admin revenue report has consistent data.
        $rate = CustomerOrder::ADMIN_FEE_RATE;

        DB::table('customer_orders')->orderBy('id')->chunkById(200, function ($orders) use ($rate) {
            foreach ($orders as $order) {
                $fee = (int) round((float) $order->total_price * $rate);

                DB::table('customer_orders')->where('id', $order->id)->update([
                    'admin_fee' => $fee,
                    'grand_total' => (float) $order->total_price + $fee,
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->dropColumn(['admin_fee', 'grand_total']);
        });
    }
};
