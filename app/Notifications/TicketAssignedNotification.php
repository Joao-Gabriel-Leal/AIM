<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Ticket $ticket,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject("Chamado {$this->ticket->code} atribuído a você")
            ->line("O chamado {$this->ticket->title} foi atribuído ao seu atendimento.")
            ->action('Abrir chamado', route('sectors.tickets.show', [$this->ticket->sector, $this->ticket]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Novo chamado atribuído',
            'body' => "Você recebeu o chamado {$this->ticket->code}.",
            'ticket_id' => $this->ticket->id,
            'sector_id' => $this->ticket->sector_id,
            'url' => route('sectors.tickets.show', [$this->ticket->sector_id, $this->ticket->id]),
        ];
    }
}
