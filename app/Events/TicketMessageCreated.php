<?php

namespace App\Events;

use App\Models\TicketMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketMessageCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public TicketMessage $message,
    ) {
        $this->message->loadMissing(['user.memberships', 'attachments', 'ticket']);
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('ticket.'.$this->message->ticket_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ticket.message.created';
    }

    public function broadcastWith(): array
    {
        $role = $this->message->user->roleInSector($this->message->ticket->sector_id);

        return [
            'message' => [
                'id' => $this->message->id,
                'body' => $this->message->body,
                'is_internal' => $this->message->is_internal,
                'is_system' => $this->message->is_system,
                'sent_at' => $this->message->created_at?->format('d/m/Y H:i'),
                'user' => [
                    'id' => $this->message->user->id,
                    'name' => $this->message->user->name,
                    'role_label' => $role?->label(),
                ],
                'attachments' => $this->message->attachments->map(fn ($attachment) => [
                    'id' => $attachment->id,
                    'original_name' => $attachment->original_name,
                    'url' => $attachment->url,
                    'human_size' => $attachment->human_size,
                ])->all(),
            ],
        ];
    }
}
