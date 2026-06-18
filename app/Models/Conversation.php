<?php

namespace App\Models;

use App\Services\ChatEligibilityService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use RuntimeException;

class Conversation extends Model
{
    use HasFactory;

    public const CONTEXT_GAPOKTAN = 'gapoktan';

    public const CONTEXT_ORDER = 'order';

    public const CONTEXT_PRODUCT = 'product';

    protected $fillable = [
        'user_one_id',
        'user_two_id',
        'context_type',
        'context_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->oldest();
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function scopeInvolving(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $query) use ($user) {
            $query->where('user_one_id', $user->id)
                ->orWhere('user_two_id', $user->id);
        });
    }

    public function otherParticipant(User $user): User
    {
        return $this->user_one_id === $user->id ? $this->userTwo : $this->userOne;
    }

    /**
     * Find or create the conversation between two users, after verifying
     * they are allowed to chat (same gapoktan, or linked by an order).
     */
    public static function startBetween(User $a, User $b): self
    {
        if ($a->is($b)) {
            throw new RuntimeException('A user cannot start a conversation with themselves.');
        }

        $context = app(ChatEligibilityService::class)->eligibleContext($a, $b);

        if (! $context) {
            throw new RuntimeException('These users are not allowed to chat with each other.');
        }

        [$userOneId, $userTwoId] = $a->id < $b->id ? [$a->id, $b->id] : [$b->id, $a->id];

        return static::firstOrCreate(
            ['user_one_id' => $userOneId, 'user_two_id' => $userTwoId],
            ['context_type' => $context['type'], 'context_id' => $context['id']],
        );
    }
}
