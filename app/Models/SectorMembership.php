<?php

namespace App\Models;

use App\Enums\SectorRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SectorMembership extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector_id',
        'user_id',
        'role',
    ];

    protected function casts(): array
    {
        return [
            'role' => SectorRole::class,
        ];
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
