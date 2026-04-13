<?php

namespace App\Enums;

enum SectorRole: string
{
    case ADMIN = 'admin';
    case TECHNICIAN = 'technician';
    case USER = 'user';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Admin do setor',
            self::TECHNICIAN => 'Técnico',
            self::USER => 'Usuário',
        };
    }

    public function isSupport(): bool
    {
        return in_array($this, [self::ADMIN, self::TECHNICIAN], true);
    }

    public function canManageSettings(): bool
    {
        return $this === self::ADMIN;
    }
}
