<?php

namespace App\Services;

use App\Enums\TicketPriority;
use App\Models\Sector;
use App\Models\SectorSla;
use App\Models\Ticket;

class TicketSlaService
{
    public function resolve(Sector $sector, TicketPriority $priority): ?SectorSla
    {
        if ($sector->relationLoaded('slas')) {
            return $sector->slas->first(fn (SectorSla $sla) => $sla->priority === $priority);
        }

        return $sector->slas()->where('priority', $priority->value)->first();
    }

    public function buildTargets(Sector $sector, TicketPriority $priority): array
    {
        $sla = $this->resolve($sector, $priority);

        return [
            'first_response_due_at' => $sla?->first_response_minutes ? now()->addMinutes($sla->first_response_minutes) : null,
            'resolution_due_at' => $sla?->resolution_minutes ? now()->addMinutes($sla->resolution_minutes) : null,
        ];
    }

    public function refreshForTicket(Ticket $ticket): void
    {
        $ticket->fill($this->buildTargets($ticket->sector, $ticket->priority));
        $ticket->save();
    }
}
