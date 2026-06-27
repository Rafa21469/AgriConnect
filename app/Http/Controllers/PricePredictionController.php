<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\OpenRouterService;
use App\Services\PricePredictionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class PricePredictionController extends Controller
{
    /**
     * Price Prediction (hybrid): angka dari PricePredictionService (data riil),
     * lalu narasi saran ditambahkan oleh LLM secara best-effort.
     */
    public function predict(
        Request $request,
        PricePredictionService $predictor,
        OpenRouterService $openRouter
    ): JsonResponse {
        $validated = $request->validate([
            'kategori' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'berat_gram' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'harga' => ['nullable', 'numeric', 'min:0'],
        ]);

        $prediction = $predictor->predict(
            $validated['kategori'],
            $validated['berat_gram'] ?? null
        );

        $kategoriLabel = Product::CATEGORIES[$validated['kategori']] ?? $validated['kategori'];

        if (! $prediction['available']) {
            return response()->json([
                'available' => false,
                'message' => "Data pasar untuk kategori \"{$kategoriLabel}\" masih terlalu sedikit untuk membuat prediksi harga yang andal. Tetapkan harga berdasarkan biaya produksi Anda.",
            ]);
        }

        $prediction['kategori_label'] = $kategoriLabel;
        $prediction['narrative'] = $this->buildNarrative(
            $openRouter,
            $kategoriLabel,
            $prediction,
            isset($validated['harga']) ? (float) $validated['harga'] : null
        );

        return response()->json($prediction + ['available' => true]);
    }

    /**
     * Narasi LLM yang HANYA boleh memakai angka yang sudah dihitung,
     * supaya tidak mengarang harga. Gagal di sini tidak menggagalkan prediksi.
     */
    private function buildNarrative(
        OpenRouterService $openRouter,
        string $kategoriLabel,
        array $prediction,
        ?float $currentPrice
    ): ?string {
        $range = $prediction['per_item'] ?? $prediction['per_kg'];
        $unit = $prediction['per_item'] !== null ? 'per item' : 'per kg';
        $basis = $prediction['basis'] === 'transaksi'
            ? "{$prediction['sample_size']} transaksi terbayar"
            : "{$prediction['sample_size']} produk listing aktif";

        $facts = [
            "Kategori: {$kategoriLabel}",
            "Rentang harga wajar ({$unit}): Rp" . number_format($range['min'], 0, ',', '.')
                . ' sampai Rp' . number_format($range['max'], 0, ',', '.'),
            "Harga tengah (median): Rp" . number_format($range['median'], 0, ',', '.'),
            "Dasar data: {$basis}",
            "Tingkat keyakinan: {$prediction['confidence']}",
        ];

        if ($currentPrice !== null && $currentPrice > 0) {
            $facts[] = "Harga yang sedang diisi petani: Rp" . number_format($currentPrice, 0, ',', '.');
        }

        $system = <<<'PROMPT'
        Anda penasihat harga untuk petani di marketplace agribisnis Indonesia.
        Tugas: beri saran penetapan harga yang singkat dan membantu.

        Aturan ketat:
        - Maksimal 2 kalimat, Bahasa Indonesia, ramah dan to the point.
        - DILARANG menyebut angka rupiah lain selain yang diberikan pada data.
        - Jika ada "harga yang sedang diisi petani", bandingkan posisinya terhadap rentang (terlalu tinggi/rendah/sudah pas).
        - Jika keyakinan "sedang", ingatkan singkat bahwa data pasar masih terbatas.
        - Keluarkan hanya teks sarannya, tanpa pembuka/penutup.
        PROMPT;

        $prompt = "Data prediksi harga:\n- " . implode("\n- ", $facts);

        try {
            $narrative = trim($openRouter->ask($prompt, maxTokens: 160, systemContext: $system));

            return $narrative !== '' ? $narrative : null;
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }
}
