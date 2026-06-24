<?php

namespace App\Services;

use App\Models\User;

/**
 * Menghitung ongkos kirim berbasis "zona berjenjang".
 *
 * Ongkir ditentukan dari perbedaan wilayah paling kasar antara lokasi penjual
 * (petani) dan lokasi tujuan pembeli, lalu dikali berat (per kg, dibulatkan ke
 * atas) dan faktor pengali kurir/layanan:
 *
 *     ongkir = ceil(berat_kg) x tarif_zona x pengali_kurir
 *
 * Urutan zona dari termurah ke termahal: sama desa < beda desa < beda kecamatan
 * < beda kabupaten/kota < beda provinsi (sepulau) < beda pulau. Tarif tiap zona
 * sudah merupakan akumulasi komponen jarak, sehingga makin jauh selalu makin
 * mahal. Pendekatan ini deterministik, gratis (tanpa API berbayar), dan bisa
 * menjangkau level desa serta konsep "beda pulau" yang tidak dimiliki API kurir.
 */
class ShippingCalculator
{
    public const ZONE_SAME_VILLAGE = 'same_village';
    public const ZONE_VILLAGE = 'village';
    public const ZONE_DISTRICT = 'district';
    public const ZONE_REGENCY = 'regency';
    public const ZONE_PROVINCE = 'province';
    public const ZONE_ISLAND = 'island';

    /**
     * Tarif dasar per kilogram untuk tiap zona (rupiah). Nilai ini sudah
     * kumulatif: makin kasar perbedaan wilayah, makin besar tarifnya.
     */
    private const TARIFF_PER_KG = [
        self::ZONE_SAME_VILLAGE => 5000,   // Penjual & pembeli satu desa/kelurahan.
        self::ZONE_VILLAGE => 8000,        // Beda desa, masih satu kecamatan.
        self::ZONE_DISTRICT => 12000,      // Beda kecamatan, masih satu kabupaten/kota.
        self::ZONE_REGENCY => 20000,       // Beda kabupaten/kota, masih satu provinsi.
        self::ZONE_PROVINCE => 32000,      // Beda provinsi, masih satu pulau.
        self::ZONE_ISLAND => 55000,        // Beda pulau.
    ];

    private const ZONE_LABELS = [
        self::ZONE_SAME_VILLAGE => 'Dalam satu desa/kelurahan',
        self::ZONE_VILLAGE => 'Beda desa, satu kecamatan',
        self::ZONE_DISTRICT => 'Beda kecamatan, satu kabupaten/kota',
        self::ZONE_REGENCY => 'Beda kabupaten/kota, satu provinsi',
        self::ZONE_PROVINCE => 'Beda provinsi, satu pulau',
        self::ZONE_ISLAND => 'Beda pulau',
    ];

    /**
     * Daftar kurir & layanan. `mult` adalah pengali terhadap tarif zona,
     * `etd` estimasi waktu pengiriman.
     */
    private const COURIERS = [
        'jne' => [
            'label' => 'JNE',
            'services' => [
                'REG' => ['label' => 'Reguler', 'mult' => 1.0, 'etd' => '2-4 hari'],
                'YES' => ['label' => 'YES (Next Day)', 'mult' => 1.6, 'etd' => '1-2 hari'],
            ],
        ],
        'jnt' => [
            'label' => 'J&T Express',
            'services' => [
                'EZ' => ['label' => 'EZ Reguler', 'mult' => 0.95, 'etd' => '2-4 hari'],
            ],
        ],
        'sicepat' => [
            'label' => 'SiCepat',
            'services' => [
                'REG' => ['label' => 'Reguler', 'mult' => 0.9, 'etd' => '2-4 hari'],
                'BEST' => ['label' => 'BEST (Besok Sampai)', 'mult' => 1.5, 'etd' => '1 hari'],
            ],
        ],
    ];

    /**
     * Pengelompokan provinsi ke pulau/region untuk mendeteksi "beda pulau".
     * Dicocokkan dengan kata kunci pada nama provinsi (dari API emsifa).
     */
    private const ISLAND_KEYWORDS = [
        'papua' => ['papua'],
        'maluku' => ['maluku'],
        'kalimantan' => ['kalimantan'],
        'sulawesi' => ['sulawesi', 'gorontalo'],
        'bali_nusa' => ['bali', 'nusa tenggara'],
        'sumatra' => ['aceh', 'sumatera', 'sumatra', 'riau', 'jambi', 'bengkulu', 'lampung', 'bangka'],
        'jawa' => ['jakarta', 'jawa', 'yogyakarta', 'banten'],
    ];

    /**
     * Hitung ongkir untuk satu kurir+layanan tertentu.
     *
     * @return array{cost:int,zone:string,zone_label:string,weight_kg:int}
     */
    public function quote(User $seller, User $destination, int $weightGram, string $courier, string $service): array
    {
        $zone = $this->resolveZone($seller, $destination);
        $weightKg = max(1, (int) ceil($weightGram / 1000));
        $mult = self::COURIERS[$courier]['services'][$service]['mult']
            ?? throw new \InvalidArgumentException("Layanan kurir tidak dikenal: {$courier}/{$service}");

        $raw = $weightKg * self::TARIFF_PER_KG[$zone] * $mult;
        // Bulatkan ke ratusan rupiah terdekat agar nominal rapi.
        $cost = (int) (round($raw / 100) * 100);

        return [
            'cost' => $cost,
            'zone' => $zone,
            'zone_label' => self::ZONE_LABELS[$zone],
            'weight_kg' => $weightKg,
        ];
    }

    /**
     * Semua opsi kurir+layanan lengkap dengan ongkirnya, siap ditampilkan di
     * halaman checkout. Tiap opsi punya `code` unik "courier:service".
     *
     * @return array<int, array<string, mixed>>
     */
    public function options(User $seller, User $destination, int $weightGram): array
    {
        $zone = $this->resolveZone($seller, $destination);
        $weightKg = max(1, (int) ceil($weightGram / 1000));
        $options = [];

        foreach (self::COURIERS as $courierKey => $courier) {
            foreach ($courier['services'] as $serviceKey => $service) {
                $raw = $weightKg * self::TARIFF_PER_KG[$zone] * $service['mult'];
                $cost = (int) (round($raw / 100) * 100);

                $options[] = [
                    'code' => "{$courierKey}:{$serviceKey}",
                    'courier' => $courierKey,
                    'service' => $serviceKey,
                    'courier_label' => $courier['label'],
                    'service_label' => $service['label'],
                    'etd' => $service['etd'],
                    'cost' => $cost,
                    'label' => "{$courier['label']} - {$service['label']}",
                ];
            }
        }

        usort($options, fn ($a, $b) => $a['cost'] <=> $b['cost']);

        return $options;
    }

    /**
     * Validasi bahwa kode "courier:service" memang ada di daftar kurir.
     */
    public function isValidOption(string $courier, string $service): bool
    {
        return isset(self::COURIERS[$courier]['services'][$service]);
    }

    public function courierLabel(string $courier): string
    {
        return self::COURIERS[$courier]['label'] ?? strtoupper($courier);
    }

    public function serviceLabel(string $courier, string $service): string
    {
        return self::COURIERS[$courier]['services'][$service]['label'] ?? $service;
    }

    /**
     * Tentukan zona berdasarkan perbedaan wilayah paling kasar. Jika sebuah
     * level wilayah kosong di salah satu pihak, level itu dianggap "berbeda"
     * agar ongkir tidak ter-estimasi terlalu rendah.
     */
    public function resolveZone(User $seller, User $destination): string
    {
        $sellerIsland = $this->islandOf($seller->provinsi);
        $destIsland = $this->islandOf($destination->provinsi);

        if ($sellerIsland !== null && $destIsland !== null && $sellerIsland !== $destIsland) {
            return self::ZONE_ISLAND;
        }

        if ($this->differs($seller->provinsi, $destination->provinsi)) {
            return self::ZONE_PROVINCE;
        }

        if ($this->differs($seller->kabupaten_kota, $destination->kabupaten_kota)) {
            return self::ZONE_REGENCY;
        }

        if ($this->differs($seller->kecamatan, $destination->kecamatan)) {
            return self::ZONE_DISTRICT;
        }

        if ($this->differs($seller->desa_kelurahan, $destination->desa_kelurahan)) {
            return self::ZONE_VILLAGE;
        }

        return self::ZONE_SAME_VILLAGE;
    }

    /**
     * Dua nilai wilayah dianggap berbeda bila tidak sama (case-insensitive),
     * atau bila salah satunya kosong/tidak diisi.
     */
    private function differs(?string $a, ?string $b): bool
    {
        $a = trim((string) $a);
        $b = trim((string) $b);

        if ($a === '' || $b === '') {
            return true;
        }

        return mb_strtolower($a) !== mb_strtolower($b);
    }

    /**
     * Petakan nama provinsi ke kelompok pulau. Mengembalikan null bila tak
     * dikenali (mis. data kosong) sehingga deteksi beda pulau dilewati.
     */
    private function islandOf(?string $provinsi): ?string
    {
        $name = mb_strtolower(trim((string) $provinsi));

        if ($name === '') {
            return null;
        }

        foreach (self::ISLAND_KEYWORDS as $island => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($name, $keyword)) {
                    return $island;
                }
            }
        }

        return null;
    }
}
