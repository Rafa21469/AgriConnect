<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\OpenRouterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ProductDescriptionController extends Controller
{
    /**
     * Smart Product Description: buat draf deskripsi produk otomatis
     * dari nama, kategori, harga, dan catatan petani memakai LLM (Agrivo AI).
     */
    public function generate(Request $request, OpenRouterService $openRouter): JsonResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', Rule::in(array_keys(Product::CATEGORIES))],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $system = <<<'PROMPT'
        Anda adalah copywriter marketplace agribisnis Indonesia (AgriConnect).
        Tugas Anda menulis deskripsi produk hasil panen yang menarik, jujur, dan meyakinkan untuk pembeli.

        Aturan:
        - Tulis dalam Bahasa Indonesia yang natural dan persuasif.
        - Panjang 2-4 kalimat (sekitar 40-80 kata).
        - Soroti kualitas, kesegaran, manfaat, dan ide penggunaan produk.
        - Hanya teks biasa: tanpa markdown, tanpa tanda bintang, tanpa judul, tanpa emoji berlebihan.
        - Jangan mengarang klaim palsu (sertifikasi, organik, asal daerah) yang tidak disebutkan petani.
        - Keluarkan HANYA teks deskripsinya saja, tanpa kalimat pembuka atau penutup tambahan.
        PROMPT;

        $detail = ['Nama produk: ' . $validated['nama_produk']];

        if (! empty($validated['kategori'])) {
            $detail[] = 'Kategori: ' . (Product::CATEGORIES[$validated['kategori']] ?? $validated['kategori']);
        }

        if (isset($validated['harga'])) {
            $detail[] = 'Harga: Rp' . number_format((float) $validated['harga'], 0, ',', '.');
        }

        if (! empty($validated['catatan'])) {
            $detail[] = 'Catatan dari petani: ' . $validated['catatan'];
        }

        $prompt = "Buatkan deskripsi produk berdasarkan data berikut:\n" . implode("\n", $detail);

        try {
            $description = trim($openRouter->ask($prompt, maxTokens: 350, systemContext: $system));
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Agrivo AI belum bisa membuat deskripsi. Periksa konfigurasi OpenRouter API key atau coba lagi nanti.',
            ], 502);
        }

        if ($description === '') {
            return response()->json([
                'message' => 'Agrivo AI tidak mengembalikan deskripsi. Silakan coba lagi.',
            ], 502);
        }

        return response()->json(['description' => $description]);
    }
}
