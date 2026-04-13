<?php

namespace App\Models;

use App\Enums\SectorRole;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector_id',
        'ticket_category_id',
        'requester_id',
        'assigned_to_id',
        'code',
        'title',
        'description',
        'priority',
        'status',
        'first_response_due_at',
        'resolution_due_at',
        'first_response_at',
        'resolved_at',
        'closed_at',
        'last_message_at',
        'reopened_count',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'priority' => TicketPriority::class,
            'status' => TicketStatus::class,
            'first_response_due_at' => 'datetime',
            'resolution_due_at' => 'datetime',
            'first_response_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'last_message_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class)->orderBy('created_at');
    }

    public function rating(): HasOne
    {
        return $this->hasOne(TicketRating::class);
    }

    public function isVisibleTo(User $user): bool
    {
        if ($user->is_super_admin || $this->requester_id === $user->id) {
            return true;
        }

        return $user->hasSectorRole($this->sector_id, [
            SectorRole::ADMIN,
            SectorRole::TECHNICIAN,
        ]);
    }

    public function canBeRated(): bool
    {
        return in_array($this->status, [TicketStatus::RESOLVED, TicketStatus::CLOSED], true)
            && $this->rating === null;
    }

    public function getFirstResponseBreachedAttribute(): bool
    {
        return $this->first_response_at === null
            && $this->first_response_due_at !== null
            && now()->greaterThan($this->first_response_due_at);
    }

    public function getResolutionBreachedAttribute(): bool
    {
        return $this->resolved_at === null
            && $this->closed_at === null
            && $this->resolution_due_at !== null
            && now()->greaterThan($this->resolution_due_at);
    }
}
