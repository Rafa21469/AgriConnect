<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerOrder extends Model
{
    use HasFactory;

    public const STATUS_CONFIRMED = 'confirmed';

    protected $fillable = [
        'customer_id',
        'product_id',
        'seller_id',
        'gapoktan_id',
        'sales_channel',
        'quantity',
        'unit_price',
        'total_price',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_method',
        'payment_method',
        'note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }
}
