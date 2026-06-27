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

    public const TYPE_SUPPORT_REPLY = 'support_reply';

    public const TYPE_PRODUCT_OUT_OF_STOCK = 'product_out_of_stock';

    public const TYPE_GAPOKTAN_JOIN_REQUEST = 'gapoktan_join_request';

    public const TYPE_GAPOKTAN_JOIN_APPROVED = 'gapoktan_join_approved';

    public const TYPE_GAPOKTAN_JOIN_REJECTED = 'gapoktan_join_rejected';

    public const TYPE_GAPOKTAN_MEMBER_ADDED = 'gapoktan_member_added';

    public const TYPE_GAPOKTAN_ROLE_CHANGED = 'gapoktan_role_changed';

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

    public function iconEmoji(): string
    {
        return match ($this->type) {
            self::TYPE_ORDER_PAID => '🛒',
            self::TYPE_ORDER_SHIPPED => '🚚',
            self::TYPE_ORDER_COMPLETED => '✅',
            self::TYPE_GAPOKTAN_SALE => '🤝',
            self::TYPE_SUPPORT_REPLY => '💬',
            self::TYPE_PRODUCT_OUT_OF_STOCK => '📦',
            self::TYPE_GAPOKTAN_JOIN_REQUEST => '🙋',
            self::TYPE_GAPOKTAN_JOIN_APPROVED => '✅',
            self::TYPE_GAPOKTAN_JOIN_REJECTED => '🚫',
            self::TYPE_GAPOKTAN_MEMBER_ADDED => '➕',
            self::TYPE_GAPOKTAN_ROLE_CHANGED => '🧑‍💼',
            self::TYPE_GAPOKTAN_PRODUCT_APPROVED => '📦',
            self::TYPE_GAPOKTAN_PRODUCT_REJECTED => '❌',
            default => '🔔',
        };
    }
}
