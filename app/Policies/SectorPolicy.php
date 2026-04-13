<?php

namespace App\Policies;

use App\Enums\SectorRole;
use App\Models\Sector;
use App\Models\User;

class SectorPolicy
{
    public function view(User $user, Sector $sector): bool
    {
        return $user->canAccessSector($sector);
    }

    public function create(User $user): bool
    {
        return $user->is_super_admin;
    }

    public function manageSettings(User $user, Sector $sector): bool
    {
        return $user->hasSectorRole($sector, SectorRole::ADMIN);
    }

    public function manageMembers(User $user, Sector $sector): bool
    {
        return $this->manageSettings($user, $sector);
    }
}
