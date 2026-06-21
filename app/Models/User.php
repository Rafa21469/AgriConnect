<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'google_id', 'avatar', 'no_hp', 'role', 'provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan', 'alamat_lengkap', 'kode_pos', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a petani
     */
    public function isPetani(): bool
    {
        return $this->role === 'petani';
    }

    /**
     * Check if user is a customer
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->isAdmin();
    }

    /**
     * URL foto profil yang bisa langsung dipakai di <img>.
     * - Kosong  -> null (fallback inisial)
     * - URL http (mis. avatar Google) -> dipakai apa adanya
     * - Selain itu dianggap path di disk "public" (hasil unggahan)
     */
    public function avatarUrl(): ?string
    {
        if (blank($this->avatar)) {
            return null;
        }

        if (Str::startsWith($this->avatar, ['http://', 'https://'])) {
            return $this->avatar;
        }

        // Kembalikan path root-relative (mis. "/storage/avatars/xxx.jpg") agar
        // gambar selalu mengikuti host yang sedang diakses (127.0.0.1:8000,
        // localhost, atau domain produksi) dan tidak tergantung APP_URL.
        $url = Storage::disk('public')->url($this->avatar);

        return parse_url($url, PHP_URL_PATH) ?: $url;
    }

    /**
     * Dipakai Filament untuk menampilkan foto profil di panel admin.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatarUrl();
    }

    /**
     * True jika avatar saat ini adalah file unggahan (bukan URL Google).
     */
    public function hasUploadedAvatar(): bool
    {
        return filled($this->avatar) && ! Str::startsWith($this->avatar, ['http://', 'https://']);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Produk yang ditandai favorit oleh customer.
     */
    public function favoriteProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'favorites')->withTimestamps();
    }

    public function hasFavorited(Product $product): bool
    {
        return $this->favoriteProducts()->whereKey($product->getKey())->exists();
    }

    public function gapoktanMemberships(): HasMany
    {
        return $this->hasMany(GapoktanMember::class);
    }

    public function ledGapoktans(): HasMany
    {
        return $this->hasMany(Gapoktan::class, 'ketua_id');
    }

    public function conversations(): Builder
    {
        return Conversation::query()->involving($this);
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function unreadAppNotificationsCount(): int
    {
        return $this->appNotifications()->whereNull('read_at')->count();
    }

    /**
     * Combined unread badge: chat messages + order/activity notifications.
     */
    public function unreadActivityCount(): int
    {
        return $this->unreadMessagesCount() + $this->unreadAppNotificationsCount();
    }

    /**
     * Recent activity feed merging chat messages and app notifications,
     * normalised to a common shape and sorted newest-first.
     *
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    public function recentActivity(int $limit = 6): \Illuminate\Support\Collection
    {
        $messages = $this->recentUnreadMessages($limit)->map(fn (Message $message) => [
            'type' => 'chat',
            'title' => $message->sender->name,
            'body' => $message->body ?: ($message->attachment_path ? '📷 Mengirim foto' : ''),
            'url' => route('chat.show', $message->conversation),
            'time' => $message->created_at,
            'icon' => strtoupper(substr($message->sender->name, 0, 1)),
            'unread' => true,
        ]);

        $notifications = $this->appNotifications()->latest()->limit($limit)->get()->map(fn (AppNotification $notification) => [
            'type' => 'order',
            'title' => $notification->title,
            'body' => $notification->body,
            // Route through "read" so clicking marks it read, then redirects to the target.
            'url' => route('notifications.read', $notification),
            'time' => $notification->created_at,
            'icon' => $notification->iconEmoji(),
            'unread' => $notification->read_at === null,
        ]);

        return $messages->concat($notifications)
            ->sortByDesc('time')
            ->take($limit)
            ->values();
    }

    public function unreadMessagesCount(): int
    {
        return $this->unreadMessagesQuery()->count();
    }

    public function recentUnreadMessages(?int $limit = null)
    {
        $query = $this->unreadMessagesQuery()
            ->with(['conversation.userOne', 'conversation.userTwo', 'sender'])
            ->latest();

        if ($limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    private function unreadMessagesQuery(): Builder
    {
        return Message::query()
            ->where('sender_id', '!=', $this->id)
            ->whereNull('read_at')
            ->whereHas('conversation', fn (Builder $query) => $query->involving($this));
    }
}
