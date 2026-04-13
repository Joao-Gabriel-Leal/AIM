<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Models\Sector;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;

class DashboardService
{
    public function global(User $user): array
    {
        $sectors = $user->is_super_admin
            ? Sector::query()->withCount('tickets')->orderBy('name')->get()
            : $user->sectors()->withCount('tickets')->orderBy('name')->get();

        $sectorIds = $sectors->pluck('id');
        $tickets = Ticket::query()
            ->whereIn('sector_id', $sectorIds)
            ->with(['sector', 'assignee', 'rating'])
            ->get();

        return [
            'executive' => $this->buildSummary($tickets),
            'recentTickets' => $tickets->sortByDesc('updated_at')->take(8),
            'sectorRanking' => $sectors->sortByDesc('tickets_count')->values(),
        ];
    }

    public function forSector(Sector $sector): array
    {
        $tickets = $sector->tickets()
            ->with(['assignee', 'requester', 'rating'])
            ->latest('updated_at')
            ->get();

        $technicianRanking = $tickets
            ->filter(fn (Ticket $ticket) => $ticket->assignee !== null)
            ->groupBy('assigned_to_id')
            ->map(function (Collection $items) {
                $assignee = $items->first()->assignee;
                $avgScore = $items->pluck('rating')->filter()->avg('score');

                return [
                    'name' => $assignee?->name ?? 'Sem técnico',
                    'resolved' => $items->filter(fn (Ticket $ticket) => in_array($ticket->status, [TicketStatus::RESOLVED, TicketStatus::CLOSED], true))->count(),
                    'avg_score' => $avgScore ? round($avgScore, 1) : null,
                ];
            })
            ->sortByDesc('resolved')
            ->values()
            ->take(5);

        return [
            'executive' => $this->buildSummary($tickets),
            'statusBreakdown' => collect(TicketStatus::cases())->map(fn (TicketStatus $status) => [
                'label' => $status->label(),
                'value' => $tickets->where('status', $status)->count(),
            ]),
            'technicianRanking' => $technicianRanking,
            'recentTickets' => $tickets->take(8),
        ];
    }

    protected function buildSummary(Collection $tickets): array
    {
        $resolvedTickets = $tickets->filter(fn (Ticket $ticket) => $ticket->resolved_at !== null);
        $respondedTickets = $tickets->filter(fn (Ticket $ticket) => $ticket->first_response_at !== null);
        $slaCompliant = $tickets->filter(fn (Ticket $ticket) => ! $ticket->first_response_breached && ! $ticket->resolution_breached);
        $ratings = $tickets->pluck('rating')->filter();

        return [
            'tickets_total' => $tickets->count(),
            'tickets_open' => $tickets->filter(fn (Ticket $ticket) => ! $ticket->status->isFinal())->count(),
            'tickets_resolved' => $resolvedTickets->count(),
            'avg_first_response_minutes' => $respondedTickets->avg(
                fn (Ticket $ticket) => $ticket->created_at->diffInMinutes($ticket->first_response_at)
            ),
            'avg_resolution_minutes' => $resolvedTickets->avg(
                fn (Ticket $ticket) => $ticket->created_at->diffInMinutes($ticket->resolved_at)
            ),
            'sla_compliance' => $tickets->count() > 0 ? round(($slaCompliant->count() / $tickets->count()) * 100, 1) : 100,
            'satisfaction' => $ratings->isNotEmpty() ? round($ratings->avg('score'), 1) : null,
        ];
    }
}
