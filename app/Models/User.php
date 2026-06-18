<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'no_hp', 'role', 'provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan', 'alamat_lengkap', 'kode_pos', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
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

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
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
