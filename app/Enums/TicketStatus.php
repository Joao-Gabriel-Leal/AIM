<?php

namespace App\Enums;

enum TicketStatus: string
{
    case OPEN = 'open';
    case IN_PROGRESS = 'in_progress';
    case WAITING_USER = 'waiting_user';
    case BACKLOG = 'backlog';
    case RESOLVED = 'resolved';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::OPEN => 'Em aberto',
            self::IN_PROGRESS => 'Em andamento',
            self::WAITING_USER => 'Aguardando usuário',
            self::BACKLOG => 'Backlog',
            self::RESOLVED => 'Resolvido',
            self::CLOSED => 'Fechado',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::OPEN => 'bg-sky-500/15 text-sky-200',
            self::IN_PROGRESS => 'bg-blue-500/15 text-blue-200',
            self::WAITING_USER => 'bg-amber-500/15 text-amber-200',
            self::BACKLOG => 'bg-fuchsia-500/15 text-fuchsia-200',
            self::RESOLVED => 'bg-emerald-500/15 text-emerald-200',
            self::CLOSED => 'bg-slate-500/15 text-slate-200',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::RESOLVED, self::CLOSED], true);
    }
}
