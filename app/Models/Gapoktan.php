<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Gapoktan extends Model
{
    use HasFactory;

    protected $fillable = [
        'ketua_id',
        'nama_gapoktan',
        'deskripsi',
        'provinsi',
        'kabupaten_kota',
        'kecamatan',
        'desa',
    ];

    protected static function booted(): void
    {
        // Lokasi gapoktan selalu mengikuti lokasi profil ketua. Berlaku di mana
        // pun gapoktan disimpan (form petani, admin Filament, pergantian ketua).
        static::saving(function (Gapoktan $gapoktan): void {
            if (blank($gapoktan->ketua_id)) {
                return;
            }

            $ketua = User::find($gapoktan->ketua_id);

            if (! $ketua
                || blank($ketua->provinsi)
                || blank($ketua->kabupaten_kota)
                || blank($ketua->kecamatan)
                || blank($ketua->desa_kelurahan)) {
                return;
            }

            $gapoktan->provinsi = $ketua->provinsi;
            $gapoktan->kabupaten_kota = $ketua->kabupaten_kota;
            $gapoktan->kecamatan = $ketua->kecamatan;
            $gapoktan->desa = $ketua->desa_kelurahan;
        });
    }

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(GapoktanMember::class);
    }

    public function ensureKetua(): ?GapoktanMember
    {
        return DB::transaction(function () {
            $gapoktan = static::query()
                ->whereKey($this->getKey())
                ->lockForUpdate()
                ->first();

            if (! $gapoktan) {
                return null;
            }

            $gapoktan->members()->whereDoesntHave('user')->delete();

            $currentKetua = $gapoktan->members()
                ->where('user_id', $gapoktan->ketua_id)
                ->where('role', GapoktanMember::ROLE_KETUA)
                ->whereHas('user')
                ->first();

            if ($currentKetua) {
                $this->setRawAttributes($gapoktan->getAttributes(), true);

                return $currentKetua;
            }

            $newKetua = $gapoktan->members()
                ->whereHas('user')
                ->orderByRaw('case when role = ? then 0 else 1 end', [GapoktanMember::ROLE_KETUA])
                ->oldest('id')
                ->first();

            if (! $newKetua) {
                $gapoktan->forceFill(['ketua_id' => null])->save();
                $this->setRawAttributes($gapoktan->getAttributes(), true);

                return null;
            }

            $gapoktan->members()
                ->where('role', GapoktanMember::ROLE_KETUA)
                ->whereKeyNot($newKetua->getKey())
                ->update(['role' => GapoktanMember::ROLE_ANGGOTA]);

            $newKetua->forceFill(['role' => GapoktanMember::ROLE_KETUA])->save();
            $gapoktan->forceFill(['ketua_id' => $newKetua->user_id])->save();

            $this->setRawAttributes($gapoktan->getAttributes(), true);

            return $newKetua->fresh('user');
        });
    }

    public static function ensureKetuaForAll(): void
    {
        static::query()
            ->select('id')
            ->chunkById(100, function ($gapoktans) {
                $gapoktans->each->ensureKetua();
            });
    }
}
