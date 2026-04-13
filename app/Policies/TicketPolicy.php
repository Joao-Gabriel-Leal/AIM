<?php

namespace App\Policies;

use App\Enums\SectorRole;
use App\Models\Sector;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user, Sector $sector): bool
    {
        return $user->canAccessSector($sector);
    }

    public function create(User $user, Sector $sector): bool
    {
        return $user->canAccessSector($sector);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $ticket->isVisibleTo($user);
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasSectorRole($ticket->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN]);
    }

    public function reply(User $user, Ticket $ticket): bool
    {
        return $ticket->isVisibleTo($user);
    }

    public function reopen(User $user, Ticket $ticket): bool
    {
        return $ticket->requester_id === $user->id;
    }

    public function rate(User $user, Ticket $ticket): bool
    {
        return $ticket->requester_id === $user->id && $ticket->canBeRated();
    }
}
