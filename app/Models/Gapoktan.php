<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function ketua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(GapoktanMember::class);
    }
}
