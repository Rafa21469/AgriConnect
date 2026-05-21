<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GapoktanMember extends Model
{
    use HasFactory;

    public const ROLE_KETUA = 'ketua';
    public const ROLE_ANGGOTA = 'anggota';

    protected $fillable = [
        'gapoktan_id',
        'user_id',
        'role',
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
