<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pencairan hasil penjualan ke petani pemilik produk, setelah dipotong komisi
 * gapoktan. amount = gross_amount - komisi_amount dari transaksi terkait.
 */
class GapoktanDisbursement extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'gapoktan_id',
        'gapoktan_transaction_id',
        'petani_id',
        'amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(GapoktanTransaction::class, 'gapoktan_transaction_id');
    }

    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }
}
