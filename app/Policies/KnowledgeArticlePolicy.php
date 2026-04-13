<?php

namespace App\Policies;

use App\Enums\KnowledgeArticleStatus;
use App\Enums\SectorRole;
use App\Models\KnowledgeArticle;
use App\Models\Sector;
use App\Models\User;

class KnowledgeArticlePolicy
{
    public function viewAny(User $user, Sector $sector): bool
    {
        return $user->canAccessSector($sector);
    }

    public function view(User $user, KnowledgeArticle $knowledgeArticle): bool
    {
        if (! $user->canAccessSector($knowledgeArticle->sector_id)) {
            return false;
        }

        return $knowledgeArticle->status === KnowledgeArticleStatus::PUBLISHED
            || $user->hasSectorRole($knowledgeArticle->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function create(User $user, Sector $sector): bool
    {
        return $user->hasSectorRole($sector, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function update(User $user, KnowledgeArticle $knowledgeArticle): bool
    {
        return $user->hasSectorRole($knowledgeArticle->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }
}
