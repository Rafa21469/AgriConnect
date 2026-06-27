<?php

namespace Database\Seeders;

use App\Models\CustomerOrder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder DEMO untuk widget "Tren Harga Pasar" di dashboard petani.
 *
 * Membuat transaksi terbayar yang tersebar pada 6 bulan terakhir sehingga
 * grafik garis terisi penuh dan tiap kategori bergerak berbeda.
 *
 * Aman & reversible:
 *  - Setiap order yang dibuat ditandai pada kolom `note` dengan TAG di bawah.
 *  - Seeder ini idempoten: order ber-TAG yang lama dihapus dulu sebelum
 *    membuat ulang, jadi menjalankannya berkali-kali tidak menumpuk data.
 *  - Rollback: `php artisan db:seed --class=PriceTrendDemoSeeder` lagi, atau
 *    hapus manual: CustomerOrder::where('note', PriceTrendDemoSeeder::TAG)->delete();
 *
 * Hanya menambah baris baru; tidak menyentuh data/transaksi yang sudah ada.
 */
class PriceTrendDemoSeeder extends Seeder
{
    public const TAG = '[SEED:price-trend-demo]';

    private const MONTHS = 6;

    /** Bentuk tren per kategori (lama -> baru), pengali terhadap harga produk. */
    private const TRAJECTORIES = [
        'sayuran' => [0.82, 0.88, 0.86, 0.93, 0.97, 1.00],
        'buah_buahan' => [1.10, 1.04, 0.99, 1.06, 1.12, 1.16],
        'biji_serealia' => [0.68, 0.76, 0.83, 0.90, 0.95, 1.00],
        'rempah' => [1.20, 1.05, 1.12, 0.95, 1.08, 1.18],
        'peternakan' => [0.90, 0.95, 1.00, 0.98, 1.04, 1.07],
        'perikanan' => [1.05, 1.00, 0.94, 1.02, 0.98, 1.06],
        'olahan' => [0.95, 1.02, 0.98, 1.05, 1.01, 1.09],
        'lainnya' => [1.00, 0.92, 1.08, 0.96, 1.10, 1.02],
    ];

    private const DEFAULT_TRAJECTORY = [0.80, 0.86, 0.91, 0.95, 1.00, 1.05];

    /** Batas wajar harga/kg; produk di luar ini (berat salah input) dilewati. */
    private const SANE_MIN_PER_KG = 100;

    private const SANE_MAX_PER_KG = 300_000;

    public function run(): void
    {
        // Bersihkan seed lama agar idempoten.
        $removed = CustomerOrder::where('note', self::TAG)->delete();

        $customer = User::query()->where('role', 'customer')->first()
            ?? User::query()->first();

        if ($customer === null) {
            $this->command?->warn('Tidak ada user untuk dijadikan customer. Seeder dilewati.');

            return;
        }

        $products = Product::query()
            ->where('berat_gram', '>', 0)
            ->whereNotNull('kategori')
            ->get();

        if ($products->isEmpty()) {
            $this->command?->warn('Tidak ada produk dengan berat valid. Seeder dilewati.');

            return;
        }

        $now = now();
        $created = 0;
        $skipped = [];

        foreach ($products as $product) {
            // Lewati produk dengan harga/kg tak masuk akal (berat salah input)
            // agar tidak mengacaukan median tren kategori.
            $perKg = (float) $product->harga / ($product->berat_gram / 1000);
            if ($perKg < self::SANE_MIN_PER_KG || $perKg > self::SANE_MAX_PER_KG) {
                $skipped[] = $product->id;

                continue;
            }

            // Jangan jadikan penjual sebagai pembeli dirinya sendiri.
            $buyerId = $product->user_id === $customer->id
                ? (User::query()->where('id', '!=', $product->user_id)->value('id') ?? $customer->id)
                : $customer->id;

            $trajectory = self::TRAJECTORIES[$product->kategori] ?? self::DEFAULT_TRAJECTORY;

            for ($m = self::MONTHS - 1; $m >= 0; $m--) {
                $monthIndex = self::MONTHS - 1 - $m;
                $factor = $trajectory[$monthIndex] ?? end($trajectory);

                // Tanggal di tengah bulan; bulan berjalan dipatok < hari ini.
                $date = $now->copy()->startOfMonth()->subMonths($m)->addDays(9);
                if ($date->greaterThan($now)) {
                    $date = $now->copy()->subDay();
                }

                // 2 order per bulan dengan sedikit variasi (noise) di harga.
                for ($i = 0; $i < 2; $i++) {
                    $noise = mt_rand(96, 104) / 100;
                    $unitPrice = max(round((float) $product->harga * $factor * $noise), 1);
                    $quantity = mt_rand(1, 5);
                    $subtotal = $unitPrice * $quantity;
                    $adminFee = round($subtotal * CustomerOrder::ADMIN_FEE_RATE);

                    CustomerOrder::create([
                        'customer_id' => $buyerId,
                        'product_id' => $product->id,
                        'seller_id' => $product->user_id,
                        'gapoktan_id' => $product->gapoktan_id,
                        'sales_channel' => $product->sales_channel,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $subtotal,
                        'admin_fee' => $adminFee,
                        'shipping_cost' => 0,
                        'grand_total' => $subtotal + $adminFee,
                        'recipient_name' => $customer->name ?? 'Pembeli Demo',
                        'recipient_phone' => '0800000000',
                        'shipping_address' => 'Alamat demo seeder tren harga',
                        'shipping_method' => 'Dikirim',
                        'payment_method' => 'midtrans',
                        'note' => self::TAG,
                        'status' => CustomerOrder::STATUS_CONFIRMED,
                        'fulfillment_status' => CustomerOrder::FULFILLMENT_COMPLETED,
                        'payment_status' => CustomerOrder::PAYMENT_STATUS_PAID,
                        'paid_at' => $date,
                        'processed_at' => $date,
                        'shipped_at' => $date,
                        'completed_at' => $date,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);

                    $created++;
                }
            }
        }

        $skippedNote = $skipped === [] ? '' : ' Dilewati (berat janggal): produk #' . implode(', #', $skipped) . '.';
        $this->command?->info("Seed tren harga: hapus {$removed} order lama, buat {$created} order baru (6 bulan terakhir).{$skippedNote}");
    }
}
