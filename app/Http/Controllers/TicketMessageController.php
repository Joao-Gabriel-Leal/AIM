<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketMessageRequest;
use App\Models\Sector;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;

class TicketMessageController extends Controller
{
    public function store(StoreTicketMessageRequest $request, Sector $sector, Ticket $ticket, TicketService $ticketService): RedirectResponse
    {
        $ticketService->addMessage($ticket, $request->validated(), $request->user());

        return back()->with('status', 'Mensagem enviada.');
    }
}
