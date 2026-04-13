<?php

namespace App\Enums;

enum TicketPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';
    case URGENT = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Baixa',
            self::MEDIUM => 'Média',
            self::HIGH => 'Alta',
            self::URGENT => 'Urgente',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::LOW => 'bg-slate-500/15 text-slate-200',
            self::MEDIUM => 'bg-blue-500/15 text-blue-200',
            self::HIGH => 'bg-amber-500/15 text-amber-200',
            self::URGENT => 'bg-rose-500/15 text-rose-200',
        };
    }
}
