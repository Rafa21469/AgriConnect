<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class HarvestPlan extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_RENCANA = 'rencana';
    public const STATUS_PANEN = 'panen';

    protected $fillable = [
        'user_id',
        'gapoktan_id',
        'komoditas',
        'luas_lahan_m2',
        'estimasi_tanggal_panen',
        'estimasi_volume_kg',
        'volume_aktual_kg',
        'foto',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'luas_lahan_m2' => 'decimal:2',
            'estimasi_tanggal_panen' => 'date',
            'estimasi_volume_kg' => 'decimal:2',
            'volume_aktual_kg' => 'decimal:2',
        ];
    }

    /**
     * URL foto dari MinIO berupa presigned URL yang berlaku sementara.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return Storage::disk('s3')->temporaryUrl($this->foto, now()->addMinutes(30));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PANEN => 'Sudah Dipanen',
            default => 'Rencana Panen',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PANEN => 'bg-emerald-50 text-emerald-700',
            default => 'bg-amber-50 text-amber-700',
        };
    }

    /**
     * Estimasi sederhana berbasis rasio rata-rata (volume_aktual_kg / luas_lahan_m2)
     * dari riwayat panen komoditas yang sama milik petani yang sama. Dipakai sementara
     * sebelum data historis cukup banyak untuk regresi linear yang lebih proper.
     */
    public static function estimateForUser(int $userId, string $komoditas, float $luasLahanM2, int $minDataPoints = 3): ?array
    {
        $riwayat = static::query()
            ->where('user_id', $userId)
            ->whereRaw('LOWER(komoditas) = ?', [mb_strtolower(trim($komoditas))])
            ->where('status', self::STATUS_PANEN)
            ->whereNotNull('volume_aktual_kg')
            ->where('luas_lahan_m2', '>', 0)
            ->get();

        if ($riwayat->count() < $minDataPoints) {
            return null;
        }

        $rataRasio = $riwayat->avg(fn ($plan) => $plan->volume_aktual_kg / $plan->luas_lahan_m2);

        return [
            'jumlah_data' => $riwayat->count(),
            'rasio_kg_per_m2' => round($rataRasio, 4),
            'estimasi_volume_kg' => round($rataRasio * $luasLahanM2, 2),
        ];
    }
}
