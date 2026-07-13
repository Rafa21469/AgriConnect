<?php

namespace App\Models;

use App\Events\NotificationCreated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    public const TYPE_ORDER_PAID = 'order_paid';

    public const TYPE_ORDER_SHIPPED = 'order_shipped';

    public const TYPE_ORDER_COMPLETED = 'order_completed';

    public const TYPE_GAPOKTAN_SALE = 'gapoktan_sale';

    public const TYPE_GAPOKTAN_DISBURSEMENT = 'gapoktan_disbursement';

    public const TYPE_SUPPORT_REPLY = 'support_reply';

    public const TYPE_PRODUCT_OUT_OF_STOCK = 'product_out_of_stock';

    public const TYPE_GAPOKTAN_JOIN_REQUEST = 'gapoktan_join_request';

    public const TYPE_GAPOKTAN_JOIN_APPROVED = 'gapoktan_join_approved';

    public const TYPE_GAPOKTAN_JOIN_REJECTED = 'gapoktan_join_rejected';

    public const TYPE_GAPOKTAN_MEMBER_ADDED = 'gapoktan_member_added';

    public const TYPE_GAPOKTAN_ROLE_CHANGED = 'gapoktan_role_changed';

    public const TYPE_GAPOKTAN_PRODUCT_SUBMITTED = 'gapoktan_product_submitted';

    public const TYPE_GAPOKTAN_PRODUCT_APPROVED = 'gapoktan_product_approved';

    public const TYPE_GAPOKTAN_PRODUCT_REJECTED = 'gapoktan_product_rejected';

    public const TYPE_GROUP_REMOVED = 'group_removed';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
        'url',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(int $userId, string $type, string $title, ?string $body = null, ?string $url = null): self
    {
        $notification = static::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'url' => $url,
        ]);

        broadcast(new NotificationCreated($notification));

        return $notification;
    }

    /**
     * Nama berkas ikon Lucide (di resources/icons) yang mewakili tipe notifikasi.
     */
    public function iconName(): string
    {
        return match ($this->type) {
            self::TYPE_ORDER_PAID => 'shopping-cart.svg',
            self::TYPE_ORDER_SHIPPED => 'send.svg',
            self::TYPE_ORDER_COMPLETED => 'package-check.svg',
            self::TYPE_GAPOKTAN_SALE => 'users.svg',
            self::TYPE_GAPOKTAN_DISBURSEMENT => 'credit-card.svg',
            self::TYPE_SUPPORT_REPLY => 'message-circle-more.svg',
            self::TYPE_PRODUCT_OUT_OF_STOCK => 'package.svg',
            self::TYPE_GAPOKTAN_JOIN_REQUEST => 'users.svg',
            self::TYPE_GAPOKTAN_JOIN_APPROVED => 'package-check.svg',
            self::TYPE_GAPOKTAN_JOIN_REJECTED => 'x.svg',
            self::TYPE_GAPOKTAN_MEMBER_ADDED => 'plus.svg',
            self::TYPE_GAPOKTAN_ROLE_CHANGED => 'users.svg',
            self::TYPE_GAPOKTAN_PRODUCT_SUBMITTED => 'package.svg',
            self::TYPE_GAPOKTAN_PRODUCT_APPROVED => 'package-check.svg',
            self::TYPE_GAPOKTAN_PRODUCT_REJECTED => 'x.svg',
            default => 'bell.svg',
        };
    }

    /**
     * Markup SVG inline ikon notifikasi, siap di-render dengan {!! !!}.
     */
    public function iconSvg(): string
    {
        $path = resource_path('icons/' . $this->iconName());

        return is_file($path) ? file_get_contents($path) : '';
    }
}
