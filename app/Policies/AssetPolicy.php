<?php

namespace App\Policies;

use App\Enums\SectorRole;
use App\Models\Asset;
use App\Models\Sector;
use App\Models\User;

class AssetPolicy
{
    public function viewAny(User $user, Sector $sector): bool
    {
        return $user->canAccessSector($sector);
    }

    public function view(User $user, Asset $asset): bool
    {
        return $user->canAccessSector($asset->sector_id);
    }

    public function create(User $user, Sector $sector): bool
    {
        return $user->hasSectorRole($sector, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function update(User $user, Asset $asset): bool
    {
        return $user->hasSectorRole($asset->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function move(User $user, Asset $asset): bool
    {
        return $this->update($user, $asset);
    }
}
