<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GapoktanMember extends Model
{
    use HasFactory;

    public const ROLE_KETUA = 'ketua';
    public const ROLE_SEKRETARIS = 'sekretaris';
    public const ROLE_BENDAHARA = 'bendahara';
    public const ROLE_ANGGOTA = 'anggota';

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';

    protected $fillable = [
        'gapoktan_id',
        'user_id',
        'role',
        'status',
    ];

    public function gapoktan(): BelongsTo
    {
        return $this->belongsTo(Gapoktan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
