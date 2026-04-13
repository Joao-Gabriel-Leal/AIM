<?php

namespace App\Policies;

use App\Enums\SectorRole;
use App\Models\Sector;
use App\Models\SoftwareLicense;
use App\Models\User;

class SoftwareLicensePolicy
{
    public function viewAny(User $user, Sector $sector): bool
    {
        return $user->hasSectorRole($sector, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function view(User $user, SoftwareLicense $softwareLicense): bool
    {
        return $user->hasSectorRole($softwareLicense->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function create(User $user, Sector $sector): bool
    {
        return $user->hasSectorRole($sector, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function update(User $user, SoftwareLicense $softwareLicense): bool
    {
        return $this->view($user, $softwareLicense);
    }

    public function assign(User $user, SoftwareLicense $softwareLicense): bool
    {
        return $this->view($user, $softwareLicense);
    }
}
