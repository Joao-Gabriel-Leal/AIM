<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Ticket $ticket,
        protected string $message,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject("Atualização no chamado {$this->ticket->code}")
            ->line($this->message)
            ->action('Ver chamado', route('sectors.tickets.show', [$this->ticket->sector, $this->ticket]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => "Chamado {$this->ticket->code}",
            'body' => $this->message,
            'ticket_id' => $this->ticket->id,
            'sector_id' => $this->ticket->sector_id,
            'url' => route('sectors.tickets.show', [$this->ticket->sector_id, $this->ticket->id]),
        ];
    }
}
