<?php

namespace App\Enums;

enum AssetStatus: string
{
    case AVAILABLE = 'available';
    case IN_USE = 'in_use';
    case MAINTENANCE = 'maintenance';
    case RETIRED = 'retired';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Disponível',
            self::IN_USE => 'Em uso',
            self::MAINTENANCE => 'Manutenção',
            self::RETIRED => 'Baixado',
            self::LOST => 'Extraviado',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::AVAILABLE => 'bg-emerald-500/15 text-emerald-200',
            self::IN_USE => 'bg-blue-500/15 text-blue-200',
            self::MAINTENANCE => 'bg-amber-500/15 text-amber-200',
            self::RETIRED => 'bg-slate-500/15 text-slate-200',
            self::LOST => 'bg-rose-500/15 text-rose-200',
        };
    }
}
