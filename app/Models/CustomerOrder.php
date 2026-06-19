<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerOrder extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'pending_payment';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_STATUS_PENDING = 'pending';

    public const PAYMENT_STATUS_PAID = 'paid';

    public const PAYMENT_STATUS_FAILED = 'failed';

    public const PAYMENT_STATUS_EXPIRED = 'expired';

    public const FULFILLMENT_PENDING = 'pending';

    public const FULFILLMENT_PROCESSING = 'processing';

    public const FULFILLMENT_SHIPPED = 'shipped';

    public const FULFILLMENT_COMPLETED = 'completed';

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
        'fulfillment_status',
        'midtrans_order_id',
        'snap_token',
        'payment_status',
        'paid_at',
        'processed_at',
        'shipped_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
            'processed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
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
        // Keep showing the product on past orders even after it is soft-deleted.
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Berhasil',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => 'Menunggu Pembayaran',
        };
    }

    public function fulfillmentLabel(): string
    {
        return match ($this->fulfillment_status) {
            self::FULFILLMENT_PROCESSING => 'Sedang Diproses',
            self::FULFILLMENT_SHIPPED => 'Dikirim',
            self::FULFILLMENT_COMPLETED => 'Selesai',
            default => 'Menunggu Diproses',
        };
    }

    public function fulfillmentBadgeClasses(): string
    {
        return match ($this->fulfillment_status) {
            self::FULFILLMENT_PROCESSING => 'bg-amber-50 text-amber-700',
            self::FULFILLMENT_SHIPPED => 'bg-sky-50 text-sky-700',
            self::FULFILLMENT_COMPLETED => 'bg-emerald-50 text-emerald-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }

    /**
     * Whether the order has been paid and is ready for the seller to fulfil.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_PAID;
    }
}
