<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Proxy ke API emsifa/api-wilayah-indonesia, dengan cache karena data
 * wilayah Indonesia statis (tidak berubah dalam jangka pendek).
 */
class WilayahController extends Controller
{
    private const BASE_URL = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    public function provinces(): JsonResponse
    {
        return $this->fetch('/provinces.json');
    }

    public function regencies(string $provinceId): JsonResponse
    {
        return $this->fetch("/regencies/{$provinceId}.json");
    }

    public function districts(string $regencyId): JsonResponse
    {
        return $this->fetch("/districts/{$regencyId}.json");
    }

    public function villages(string $districtId): JsonResponse
    {
        return $this->fetch("/villages/{$districtId}.json");
    }

    private function fetch(string $path): JsonResponse
    {
        $data = Cache::remember("wilayah{$path}", now()->addDays(7), function () use ($path) {
            $response = Http::timeout(5)->get(self::BASE_URL.$path);

            return $response->successful() ? $response->json() : null;
        });

        if ($data === null) {
            return response()->json(['message' => 'Gagal memuat data wilayah.'], 502);
        }

        return response()->json($data);
    }
}
