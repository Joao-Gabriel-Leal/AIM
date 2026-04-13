<?php

namespace App\Http\Controllers;

use App\Enums\SectorRole;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Sector;
use App\Models\Ticket;
use App\Services\KnowledgeBaseService;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request, Sector $sector): View
    {
        $this->authorize('viewAny', [Ticket::class, $sector]);

        $user = $request->user();
        $query = $sector->tickets()->with(['category', 'requester', 'assignee', 'rating'])->latest('updated_at');

        if (! $user->hasSectorRole($sector, [SectorRole::ADMIN, SectorRole::TECHNICIAN])) {
            $query->where('requester_id', $user->id);
        }

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        if ($priority = $request->string('priority')->toString()) {
            $query->where('priority', $priority);
        }

        return view('tickets.index', [
            'sector' => $sector,
            'tickets' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['search', 'status', 'priority']),
        ]);
    }

    public function create(Sector $sector, KnowledgeBaseService $knowledgeBaseService): View
    {
        $this->authorize('create', [Ticket::class, $sector]);

        return view('tickets.create', [
            'sector' => $sector->load('ticketCategories'),
            'suggestedArticles' => $knowledgeBaseService->suggest($sector, '', 4),
        ]);
    }

    public function store(StoreTicketRequest $request, Sector $sector, TicketService $ticketService): RedirectResponse
    {
        $ticket = $ticketService->create($sector, $request->validated(), $request->user());

        return redirect()
            ->route('sectors.tickets.show', [$sector, $ticket])
            ->with('status', 'Chamado criado com sucesso.');
    }

    public function show(Sector $sector, Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        return view('tickets.show', [
            'sector' => $sector,
            'ticket' => $ticket->load([
                'category',
                'requester',
                'assignee',
                'rating',
                'messages.user.memberships',
                'messages.attachments',
            ]),
            'categories' => $sector->ticketCategories()->orderBy('name')->get(),
            'technicians' => $sector->users()
                ->wherePivotIn('role', [SectorRole::ADMIN->value, SectorRole::TECHNICIAN->value])
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(UpdateTicketRequest $request, Sector $sector, Ticket $ticket, TicketService $ticketService): RedirectResponse
    {
        $ticketService->updateWorkflow($ticket, $request->validated(), $request->user());

        return back()->with('status', 'Fluxo do chamado atualizado.');
    }

    public function reopen(Request $request, Sector $sector, Ticket $ticket, TicketService $ticketService): RedirectResponse
    {
        $this->authorize('reopen', $ticket);
        $ticketService->reopen($ticket, $request->user(), $request->string('reason')->toString());

        return back()->with('status', 'Chamado reaberto.');
    }
}
