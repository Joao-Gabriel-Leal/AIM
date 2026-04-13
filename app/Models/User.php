<?php

namespace App\Models;

use App\Enums\SectorRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'job_title',
        'is_super_admin',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_super_admin' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(SectorMembership::class);
    }

    public function sectors(): BelongsToMany
    {
        return $this->belongsToMany(Sector::class, 'sector_memberships')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function requestedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'requester_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to_id');
    }

    public function ticketMessages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'responsible_user_id');
    }

    public function licenseAssignments(): HasMany
    {
        return $this->hasMany(LicenseAssignment::class);
    }

    public function roleInSector(Sector|int $sector): ?SectorRole
    {
        $sectorId = $sector instanceof Sector ? $sector->getKey() : $sector;

        $membership = $this->relationLoaded('memberships')
            ? $this->memberships->firstWhere('sector_id', $sectorId)
            : $this->memberships()->where('sector_id', $sectorId)->first();

        return $membership?->role;
    }

    public function hasSectorRole(Sector|int $sector, array|SectorRole|string $roles): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        $role = $this->roleInSector($sector);

        if (! $role) {
            return false;
        }

        $expectedRoles = collect(Arr::wrap($roles))
            ->map(fn (SectorRole|string $item) => $item instanceof SectorRole ? $item->value : $item)
            ->all();

        return in_array($role->value, $expectedRoles, true);
    }

    public function canAccessSector(Sector|int $sector): bool
    {
        return $this->is_super_admin || $this->roleInSector($sector) !== null;
    }
}
