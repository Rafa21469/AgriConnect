<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Catatan komisi gapoktan untuk satu pesanan customer yang sudah dibayar.
 * gross_amount = nilai produk, komisi_amount = gross x (komisi_persen / 100).
 */
class GapoktanTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'gapoktan_id',
        'customer_order_id',
        'gross_amount',
        'komisi_persen',
        'komisi_amount',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'decimal:2',
            'komisi_persen' => 'decimal:2',
            'komisi_amount' => 'decimal:2',
        ];
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function customerOrder(): BelongsTo
    {
        return $this->belongsTo(CustomerOrder::class);
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(GapoktanDisbursement::class);
    }
}
