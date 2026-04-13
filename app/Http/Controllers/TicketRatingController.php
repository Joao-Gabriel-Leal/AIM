<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRatingRequest;
use App\Models\Sector;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;

class TicketRatingController extends Controller
{
    public function store(StoreTicketRatingRequest $request, Sector $sector, Ticket $ticket, TicketService $ticketService): RedirectResponse
    {
        $ticketService->rate($ticket, $request->validated(), $request->user());

        return back()->with('status', 'Avaliação registrada.');
    }
}
