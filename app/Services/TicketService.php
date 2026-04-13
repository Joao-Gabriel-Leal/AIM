<?php

namespace App\Services;

use App\Enums\SectorRole;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Events\TicketMessageCreated;
use App\Events\TicketStatusChanged;
use App\Models\Sector;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Notifications\TicketAssignedNotification;
use App\Notifications\TicketUpdatedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketService
{
    public function __construct(
        protected TicketSlaService $slaService,
    ) {
    }

    public function create(Sector $sector, array $data, User $requester): Ticket
    {
        return DB::transaction(function () use ($sector, $data, $requester): Ticket {
            $priority = TicketPriority::from($data['priority']);

            $ticket = $sector->tickets()->create([
                'ticket_category_id' => $data['ticket_category_id'],
                'requester_id' => $requester->id,
                'code' => $this->generateCode($sector),
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $priority,
                'status' => TicketStatus::OPEN,
                'last_message_at' => now(),
                ...$this->slaService->buildTargets($sector, $priority),
            ]);

            $message = $ticket->messages()->create([
                'user_id' => $requester->id,
                'body' => $data['description'],
                'is_internal' => false,
                'is_system' => false,
            ]);

            $this->storeAttachments($message, $data['attachments'] ?? [], $requester);
            $this->notifySupportTeam($ticket->fresh(['sector', 'requester']));

            return $ticket->load(['category', 'requester', 'assignee', 'messages.attachments', 'messages.user', 'rating']);
        });
    }

    public function addMessage(Ticket $ticket, array $data, User $author): TicketMessage
    {
        return DB::transaction(function () use ($ticket, $data, $author): TicketMessage {
            $message = $ticket->messages()->create([
                'user_id' => $author->id,
                'body' => $data['body'] ?? null,
                'is_internal' => $author->hasSectorRole($ticket->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN])
                    ? (bool) ($data['is_internal'] ?? false)
                    : false,
                'is_system' => false,
            ]);

            $this->storeAttachments($message, $data['attachments'] ?? [], $author);

            $statusChanged = false;

            if ($ticket->first_response_at === null && $author->hasSectorRole($ticket->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN])) {
                $ticket->first_response_at = now();
                $statusChanged = true;
            }

            if ($ticket->status === TicketStatus::WAITING_USER && $author->id === $ticket->requester_id) {
                $ticket->status = TicketStatus::OPEN;
                $statusChanged = true;
            }

            if ($ticket->status === TicketStatus::OPEN && $author->hasSectorRole($ticket->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN])) {
                $ticket->status = TicketStatus::IN_PROGRESS;
                $statusChanged = true;
            }

            $ticket->last_message_at = now();
            $ticket->save();

            $message->load(['user.memberships', 'attachments', 'ticket']);

            if (! $message->is_internal) {
                TicketMessageCreated::dispatch($message);
            }

            if ($statusChanged) {
                TicketStatusChanged::dispatch($ticket->fresh(['sector']));
            }

            $this->notifyMessageAudience($ticket->fresh(['requester', 'assignee', 'sector']), $author);

            return $message;
        });
    }

    public function updateWorkflow(Ticket $ticket, array $data, User $actor): Ticket
    {
        return DB::transaction(function () use ($ticket, $data, $actor): Ticket {
            $originalAssignee = $ticket->assigned_to_id;
            $originalStatus = $ticket->status;

            if (filled($data['assigned_to_id'] ?? null)) {
                $assignee = User::query()->find($data['assigned_to_id']);

                if (! $assignee?->hasSectorRole($ticket->sector_id, [SectorRole::ADMIN, SectorRole::TECHNICIAN])) {
                    throw ValidationException::withMessages([
                        'assigned_to_id' => 'O usuário selecionado não atua como técnico neste setor.',
                    ]);
                }
            }

            $ticket->fill([
                'ticket_category_id' => $data['ticket_category_id'] ?? $ticket->ticket_category_id,
                'assigned_to_id' => $data['assigned_to_id'] ?? $ticket->assigned_to_id,
                'priority' => $data['priority'] ?? $ticket->priority,
                'status' => $data['status'] ?? $ticket->status,
            ]);

            if (filled($data['priority'] ?? null)) {
                $ticket->fill($this->slaService->buildTargets($ticket->sector, TicketPriority::from($data['priority'])));
            }

            if ($ticket->status === TicketStatus::RESOLVED && $ticket->resolved_at === null) {
                $ticket->resolved_at = now();
            }

            if ($ticket->status === TicketStatus::CLOSED && $ticket->closed_at === null) {
                $ticket->closed_at = now();
            }

            if (! in_array($ticket->status, [TicketStatus::RESOLVED, TicketStatus::CLOSED], true)) {
                $ticket->resolved_at = null;
                $ticket->closed_at = null;
            }

            $ticket->save();

            if ($originalAssignee !== $ticket->assigned_to_id && $ticket->assignee) {
                $ticket->assignee->notify(new TicketAssignedNotification($ticket->fresh(['sector', 'requester'])));
            }

            if ($originalStatus !== $ticket->status) {
                TicketStatusChanged::dispatch($ticket->fresh(['sector']));
            }

            $this->appendSystemMessage($ticket, sprintf(
                '%s atualizou o chamado para %s.',
                $actor->name,
                $ticket->status->label()
            ), $actor);

            $this->notifyMessageAudience($ticket->fresh(['requester', 'assignee', 'sector']), $actor);

            return $ticket->fresh(['category', 'requester', 'assignee', 'messages.attachments', 'messages.user', 'rating']);
        });
    }

    public function reopen(Ticket $ticket, User $actor, ?string $reason = null): Ticket
    {
        $ticket->update([
            'status' => TicketStatus::OPEN,
            'resolved_at' => null,
            'closed_at' => null,
            'reopened_count' => $ticket->reopened_count + 1,
        ]);

        $this->appendSystemMessage($ticket, sprintf(
            '%s reabriu o chamado.%s',
            $actor->name,
            $reason ? ' Motivo: '.$reason : ''
        ), $actor);

        TicketStatusChanged::dispatch($ticket->fresh(['sector']));
        $this->notifySupportTeam($ticket->fresh(['sector', 'requester']));

        return $ticket->fresh(['category', 'requester', 'assignee', 'messages.attachments', 'messages.user', 'rating']);
    }

    public function rate(Ticket $ticket, array $data, User $user): Ticket
    {
        DB::transaction(function () use ($ticket, $data, $user): void {
            $ticket->rating()->create([
                'user_id' => $user->id,
                'is_approved' => $data['is_approved'],
                'score' => $data['is_approved'] ? $data['score'] : null,
                'comment' => $data['comment'] ?? null,
                'rated_at' => now(),
            ]);

            if (! $data['is_approved']) {
                $ticket->update([
                    'status' => TicketStatus::OPEN,
                    'resolved_at' => null,
                    'closed_at' => null,
                    'reopened_count' => $ticket->reopened_count + 1,
                ]);

                $this->appendSystemMessage($ticket, sprintf(
                    '%s reprovou o atendimento e o chamado foi reaberto.%s',
                    $user->name,
                    filled($data['reopen_reason'] ?? null) ? ' Motivo: '.$data['reopen_reason'] : ''
                ), $user);
            } else {
                $ticket->update([
                    'status' => TicketStatus::CLOSED,
                    'closed_at' => now(),
                ]);

                $this->appendSystemMessage($ticket, sprintf(
                    '%s aprovou o atendimento com nota %d.',
                    $user->name,
                    $data['score']
                ), $user);
            }

            TicketStatusChanged::dispatch($ticket->fresh(['sector']));
        });

        return $ticket->fresh(['category', 'requester', 'assignee', 'messages.attachments', 'messages.user', 'rating']);
    }

    protected function appendSystemMessage(Ticket $ticket, string $body, ?User $actor = null): void
    {
        $message = $ticket->messages()->create([
            'user_id' => $actor?->id ?? $ticket->requester_id,
            'body' => $body,
            'is_internal' => false,
            'is_system' => true,
        ]);

        $ticket->update([
            'last_message_at' => now(),
        ]);

        $message->load(['user.memberships', 'attachments', 'ticket']);
        TicketMessageCreated::dispatch($message);
    }

    protected function notifySupportTeam(Ticket $ticket): void
    {
        $recipients = $ticket->sector->users()
            ->wherePivotIn('role', [SectorRole::ADMIN->value, SectorRole::TECHNICIAN->value])
            ->where('users.id', '!=', $ticket->requester_id)
            ->get();

        Notification::send($recipients, new TicketUpdatedNotification($ticket, 'Novo chamado aguardando atendimento.'));
    }

    protected function notifyMessageAudience(Ticket $ticket, User $author): void
    {
        $recipients = collect([$ticket->requester, $ticket->assignee])
            ->filter()
            ->reject(fn (User $user) => $user->id === $author->id)
            ->unique('id')
            ->values();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new TicketUpdatedNotification($ticket, 'Houve uma nova interação no chamado.'));
    }

    protected function storeAttachments(TicketMessage $message, array $attachments, User $user): void
    {
        collect($attachments)
            ->filter(fn ($file) => $file instanceof UploadedFile)
            ->each(function (UploadedFile $file) use ($message, $user): void {
                $disk = config('filesystems.default', 'public');
                $path = $file->store(sprintf('tickets/%s/messages', $message->ticket_id), $disk);

                $message->attachments()->create([
                    'user_id' => $user->id,
                    'disk' => $disk,
                    'path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                ]);
            });
    }

    protected function generateCode(Sector $sector): string
    {
        $prefix = Str::upper(Str::substr(Str::slug($sector->slug ?: $sector->name, ''), 0, 4));
        $sequence = $sector->tickets()->count() + 1;

        do {
            $code = sprintf('%s-%s-%04d', $prefix, now()->format('ymd'), $sequence);
            $sequence++;
        } while (Ticket::query()->where('code', $code)->exists());

        return $code;
    }
}
