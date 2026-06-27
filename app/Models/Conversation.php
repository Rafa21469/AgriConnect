<?php

namespace App\Models;

use App\Services\ChatEligibilityService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use RuntimeException;

class Conversation extends Model
{
    use HasFactory;

    public const CONTEXT_GAPOKTAN = 'gapoktan';

    public const CONTEXT_ORDER = 'order';

    public const CONTEXT_PRODUCT = 'product';

    public const TYPE_PRIVATE = 'private';

    public const TYPE_GROUP = 'group';

    protected $fillable = [
        'type',
        'name',
        'photo_path',
        'user_one_id',
        'user_two_id',
        'context_type',
        'context_id',
        'last_message_at',
        'pinned_message_id',
        'pinned_by_id',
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

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_participants')
            ->withPivot('last_read_at', 'is_admin')
            ->withTimestamps();
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(ConversationBlock::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(MemberReport::class);
    }

    /**
     * @return array<int, int>
     */
    public function blockedUserIds(): array
    {
        return $this->blocks()->pluck('user_id')->all();
    }

    public function isGroupAdmin(User $user): bool
    {
        return $this->isGroup()
            && $this->participants()
                ->where('users.id', $user->id)
                ->wherePivot('is_admin', true)
                ->exists();
    }

    /**
     * URL foto grup yang bisa langsung dipakai di <img>; null bila belum ada.
     * Mengikuti pola User::avatarUrl (file privat di MinIO -> presigned URL).
     */
    public function photoUrl(): ?string
    {
        if (blank($this->photo_path)) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk('s3')->temporaryUrl($this->photo_path, now()->addMinutes(30));
    }

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class, 'context_id');
    }

    public function pinnedMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'pinned_message_id');
    }

    public function pinnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pinned_by_id');
    }

    public function isGroup(): bool
    {
        return $this->type === self::TYPE_GROUP;
    }

    public function scopeInvolving(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $query) use ($user) {
            $query->where('user_one_id', $user->id)
                ->orWhere('user_two_id', $user->id)
                ->orWhereHas('participants', function (Builder $query) use ($user) {
                    $query->where('users.id', $user->id);
                });
        });
    }

    public function otherParticipant(User $user): User
    {
        return $this->user_one_id === $user->id ? $this->userTwo : $this->userOne;
    }

    /**
     * Jumlah pesan yang belum dibaca oleh $user pada percakapan ini.
     * Privat memakai kolom read_at per pesan; grup memakai last_read_at
     * pada pivot peserta. Pesan sistem (tanpa pengirim) tidak dihitung.
     */
    public function unreadCountFor(User $user): int
    {
        $query = $this->messages()->where('sender_id', '!=', $user->id);

        if ($this->isGroup()) {
            $lastReadAt = $this->participants()
                ->where('users.id', $user->id)
                ->first()?->pivot?->last_read_at;

            if ($lastReadAt) {
                $query->where('created_at', '>', $lastReadAt);
            }
        } else {
            $query->whereNull('read_at');
        }

        return $query->count();
    }

    public function displayNameFor(User $user): string
    {
        return $this->isGroup() ? (string) $this->name : $this->otherParticipant($user)->name;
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
