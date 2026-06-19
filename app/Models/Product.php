<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    public const SALES_CHANNEL_MANDIRI = 'mandiri';
    public const SALES_CHANNEL_GAPOKTAN = 'gapoktan';

    public const STATUS_PENDING_GAPOKTAN = 'menunggu_gapoktan';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_REJECTED = 'ditolak';

    protected $fillable = [
        'user_id',
        'gapoktan_id',
        'nama_produk',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
        'sales_channel',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function salesChannelLabel(): string
    {
        return match ($this->sales_channel) {
            self::SALES_CHANNEL_GAPOKTAN => 'Melalui Gapoktan',
            default => 'Jual Mandiri',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_GAPOKTAN => 'Menunggu Gapoktan',
            self::STATUS_REJECTED => 'Ditolak',
            default => 'Tampil di Marketplace',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_GAPOKTAN => 'bg-amber-50 text-amber-700',
            self::STATUS_REJECTED => 'bg-red-50 text-red-700',
            default => 'bg-emerald-50 text-emerald-700',
        };
    }
}
