<?php

namespace App\Services;

use App\Models\CustomerOrder;
use App\Models\Product;
use Closure;
use Illuminate\Support\Collection;

/**
 * Price Prediction: memperkirakan rentang harga wajar sebuah komoditas
 * dari data riil platform (transaksi terbayar + listing aktif), bukan tebakan.
 *
 * Harga dinormalisasi ke per-kilogram (harga / berat) agar produk dengan
 * kemasan berbeda bisa dibandingkan secara adil, lalu (bila perlu) dikonversi
 * kembali ke harga per item sesuai berat produk petani.
 *
 * Dipakai bersama oleh: form produk (per kategori) dan harvest planning
 * (per nama komoditas) — keduanya berbagi inti perhitungan yang sama.
 */
class PricePredictionService
{
    /** Jendela waktu transaksi yang dianggap relevan dengan kondisi pasar. */
    private const SALES_WINDOW_DAYS = 90;

    /** Minimal sampel agar sebuah tier dianggap layak dipakai. */
    private const MIN_SALES_SAMPLE = 5;

    private const MIN_LISTING_SAMPLE = 3;

    /**
     * Prediksi harga untuk sebuah kategori produk.
     *
     * @return array{available: bool, confidence: string, basis: ?string, sample_size: int, per_kg: ?array{min: float, median: float, max: float}, per_item: ?array{min: float, median: float, max: float}, berat_gram: ?int}
     */
    public function predict(string $kategori, ?int $beratGram = null): array
    {
        return $this->resolve(
            salesQuery: fn () => $this->paidSalePricesPerKg(fn ($q) => $q->where('products.kategori', $kategori)),
            listingQuery: fn () => $this->activeListingPricesPerKg(fn ($q) => $q->where('kategori', $kategori)),
            beratGram: $beratGram,
        );
    }

    /**
     * Prediksi harga per-kg untuk sebuah komoditas (dicocokkan dengan nama produk).
     * Tidak mengonversi ke per item karena perencanaan panen memakai satuan kg.
     *
     * @return array{available: bool, confidence: string, basis: ?string, sample_size: int, per_kg: ?array{min: float, median: float, max: float}, per_item: ?array{min: float, median: float, max: float}, berat_gram: ?int}
     */
    public function predictByCommodity(string $komoditas): array
    {
        $like = '%' . $this->escapeLike(trim($komoditas)) . '%';

        return $this->resolve(
            salesQuery: fn () => $this->paidSalePricesPerKg(fn ($q) => $q->where('products.nama_produk', 'LIKE', $like)),
            listingQuery: fn () => $this->activeListingPricesPerKg(fn ($q) => $q->where('nama_produk', 'LIKE', $like)),
            beratGram: null,
        );
    }

    /**
     * Inti penentuan tier: transaksi terbayar dulu, fallback ke listing aktif,
     * lalu nyatakan tidak tersedia bila data tetap tak cukup.
     */
    private function resolve(Closure $salesQuery, Closure $listingQuery, ?int $beratGram): array
    {
        // Tier 1 — transaksi terbayar yang cukup banyak (keyakinan tinggi).
        $salesPerKg = $salesQuery();

        if ($salesPerKg->count() >= self::MIN_SALES_SAMPLE) {
            return $this->assemble($salesPerKg, 'transaksi', 'tinggi', $beratGram);
        }

        // Tier 2 — fallback ke harga listing aktif yang cukup (keyakinan sedang).
        $listingPerKg = $listingQuery();

        if ($listingPerKg->count() >= self::MIN_LISTING_SAMPLE) {
            return $this->assemble($listingPerKg, 'listing', 'sedang', $beratGram);
        }

        // Sampel terlalu sedikit: satu data outlier (mis. berat salah input)
        // bisa membuat harga/kg ngawur, jadi lebih jujur menyatakan tak tersedia.
        return $this->unavailable($beratGram);
    }

    private function assemble(Collection $perKg, string $basis, string $confidence, ?int $beratGram): array
    {
        $rangeKg = [
            'min' => $this->percentile($perKg, 25),
            'median' => $this->percentile($perKg, 50),
            'max' => $this->percentile($perKg, 75),
        ];

        $rangeItem = null;
        if ($beratGram !== null && $beratGram > 0) {
            $factor = $beratGram / 1000;
            $rangeItem = [
                'min' => round($rangeKg['min'] * $factor),
                'median' => round($rangeKg['median'] * $factor),
                'max' => round($rangeKg['max'] * $factor),
            ];
        }

        return [
            'available' => true,
            'confidence' => $confidence,
            'basis' => $basis,
            'sample_size' => $perKg->count(),
            'per_kg' => [
                'min' => round($rangeKg['min']),
                'median' => round($rangeKg['median']),
                'max' => round($rangeKg['max']),
            ],
            'per_item' => $rangeItem,
            'berat_gram' => $beratGram,
        ];
    }

    private function unavailable(?int $beratGram): array
    {
        return [
            'available' => false,
            'confidence' => 'rendah',
            'basis' => null,
            'sample_size' => 0,
            'per_kg' => null,
            'per_item' => null,
            'berat_gram' => $beratGram,
        ];
    }

    /**
     * Tren harga pasar bulanan (median per-kg) untuk sejumlah kategori,
     * dari transaksi terbayar platform. Dipakai widget dashboard petani.
     *
     * @param  string[]  $kategoris
     * @return array<int, array{kategori: string, label: string, points: array<int, array{label: string, ym: string, median: ?float, sample: int}>, current: ?float, change_pct: ?float, has_data: bool}>
     */
    public function priceTrendForCategories(array $kategoris, int $months = 6): array
    {
        $kategoris = array_values(array_unique(array_filter($kategoris)));

        if ($kategoris === [] || $months < 1) {
            return [];
        }

        $start = now()->startOfMonth()->subMonths($months - 1);

        $rows = CustomerOrder::query()
            ->join('products', 'products.id', '=', 'customer_orders.product_id')
            ->where('customer_orders.payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->whereIn('products.kategori', $kategoris)
            ->where('products.berat_gram', '>', 0)
            ->where('customer_orders.created_at', '>=', $start)
            ->selectRaw('products.kategori as kategori, customer_orders.created_at as created_at, customer_orders.unit_price / (products.berat_gram / 1000.0) as per_kg')
            ->get();

        // Rangka bulan (lama -> baru) agar bulan tanpa transaksi tetap muncul.
        $monthSkeleton = [];
        for ($i = 0; $i < $months; $i++) {
            $month = (clone $start)->addMonths($i);
            $monthSkeleton[$month->format('Y-m')] = $month->translatedFormat('M');
        }

        // Kelompokkan harga per-kg ke [kategori][Y-m].
        $buckets = [];
        foreach ($rows as $row) {
            $perKg = (float) $row->per_kg;
            if ($perKg <= 0) {
                continue;
            }
            $buckets[$row->kategori][$row->created_at->format('Y-m')][] = $perKg;
        }

        $result = [];
        foreach ($kategoris as $kategori) {
            $points = [];
            $lastMedian = null;
            $prevMedian = null;

            foreach ($monthSkeleton as $ym => $label) {
                $values = collect($buckets[$kategori][$ym] ?? []);
                $median = $values->isEmpty() ? null : round($this->percentile($values, 50));

                if ($median !== null) {
                    $prevMedian = $lastMedian;
                    $lastMedian = $median;
                }

                $points[] = [
                    'label' => $label,
                    'ym' => $ym,
                    'median' => $median,
                    'sample' => $values->count(),
                ];
            }

            $changePct = ($lastMedian !== null && $prevMedian !== null && $prevMedian > 0)
                ? round((($lastMedian - $prevMedian) / $prevMedian) * 100, 1)
                : null;

            $result[] = [
                'kategori' => $kategori,
                'label' => Product::CATEGORIES[$kategori] ?? 'Lainnya',
                'points' => $points,
                'current' => $lastMedian,
                'change_pct' => $changePct,
                'has_data' => $lastMedian !== null,
            ];
        }

        return $result;
    }

    /** Harga per-kg dari pesanan yang sudah dibayar dalam jendela waktu. */
    private function paidSalePricesPerKg(Closure $filter): Collection
    {
        $query = CustomerOrder::query()
            ->join('products', 'products.id', '=', 'customer_orders.product_id')
            ->where('customer_orders.payment_status', CustomerOrder::PAYMENT_STATUS_PAID)
            ->where('customer_orders.created_at', '>=', now()->subDays(self::SALES_WINDOW_DAYS))
            ->where('products.berat_gram', '>', 0)
            ->selectRaw('customer_orders.unit_price / (products.berat_gram / 1000.0) as per_kg');

        $filter($query);

        return $this->toPositiveFloats($query->pluck('per_kg'));
    }

    /** Harga per-kg dari produk yang sedang tayang dan punya stok. */
    private function activeListingPricesPerKg(Closure $filter): Collection
    {
        $query = Product::query()
            ->where('status', Product::STATUS_PUBLISHED)
            ->where('stok', '>', 0)
            ->where('berat_gram', '>', 0)
            ->selectRaw('harga / (berat_gram / 1000.0) as per_kg');

        $filter($query);

        return $this->toPositiveFloats($query->pluck('per_kg'));
    }

    private function toPositiveFloats(Collection $values): Collection
    {
        return $values
            ->map(fn ($value) => (float) $value)
            ->filter(fn ($value) => $value > 0)
            ->values();
    }

    /** Lolos-kan karakter wildcard agar input petani tidak ditafsirkan sebagai pola LIKE. */
    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    /** Persentil dengan interpolasi linier (Collection nilai numerik). */
    private function percentile(Collection $values, float $p): float
    {
        $sorted = $values->sort()->values();
        $count = $sorted->count();

        if ($count === 0) {
            return 0.0;
        }

        if ($count === 1) {
            return (float) $sorted->first();
        }

        $rank = ($p / 100) * ($count - 1);
        $low = (int) floor($rank);
        $high = (int) ceil($rank);

        if ($low === $high) {
            return (float) $sorted[$low];
        }

        $weight = $rank - $low;

        return (float) $sorted[$low] * (1 - $weight) + (float) $sorted[$high] * $weight;
    }
}
