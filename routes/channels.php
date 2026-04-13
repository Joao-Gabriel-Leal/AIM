<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('ticket.{ticketId}', function (User $user, int $ticketId): bool {
    $ticket = Ticket::query()->find($ticketId);

    return $ticket?->isVisibleTo($user) ?? false;
});
