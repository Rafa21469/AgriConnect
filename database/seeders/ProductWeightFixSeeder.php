<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Perbaikan data: menormalkan berat produk yang jelas salah input.
 *
 * Beberapa produk dibuat dengan `berat_gram` sangat kecil (mis. 3 gram untuk
 * sayuran seharga Rp5.000) sehingga harga-per-kg meledak dan merusak prediksi
 * harga serta tren. Seeder ini menormalkan berat produk yang harga/kg-nya di
 * atas ambang wajar menjadi 1 kg (1000 g) — asumsi paling lazim: harga yang
 * dimaksud adalah harga per kilogram.
 *
 * Idempoten & berbasis aturan (bukan ID): produk yang sudah wajar dibiarkan,
 * jadi aman dijalankan berkali-kali.
 */
class ProductWeightFixSeeder extends Seeder
{
    /** Di atas ini, berat dianggap salah input. */
    private const SANE_MAX_PER_KG = 300_000;

    /** Berat default setelah dinormalkan. */
    private const NORMALIZED_BERAT_GRAM = 1000;

    public function run(): void
    {
        $fixed = [];

        Product::query()
            ->where('berat_gram', '>', 0)
            ->chunkById(200, function ($products) use (&$fixed) {
                foreach ($products as $product) {
                    $perKg = (float) $product->harga / ($product->berat_gram / 1000);

                    if ($perKg <= self::SANE_MAX_PER_KG) {
                        continue;
                    }

                    $old = $product->berat_gram;
                    $product->berat_gram = self::NORMALIZED_BERAT_GRAM;
                    $product->save();

                    $fixed[] = "#{$product->id} {$product->nama_produk} ({$old}g -> " . self::NORMALIZED_BERAT_GRAM . 'g)';
                }
            });

        if ($fixed === []) {
            $this->command?->info('Perbaikan berat: tidak ada produk janggal, semua sudah wajar.');

            return;
        }

        $this->command?->info('Perbaikan berat: ' . count($fixed) . ' produk dinormalkan -> ' . implode(', ', $fixed));
    }
}
