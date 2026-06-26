<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Penyimpanan setting platform global berbasis key-value.
 * Saat ini dipakai untuk komisi gapoktan (persen) yang diatur admin.
 */
class PlatformSetting extends Model
{
    public const KEY_GAPOKTAN_KOMISI_PERSEN = 'gapoktan_komisi_persen';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Komisi gapoktan global dalam persen (mis. 5.00).
     */
    public static function gapoktanKomisiPersen(): float
    {
        return (float) static::get(self::KEY_GAPOKTAN_KOMISI_PERSEN, '0');
    }
}
