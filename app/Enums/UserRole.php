<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Staff = 'staff';
    case Adopter = 'adopter';

    public function isStaff(): bool
    {
        return $this === self::Admin || $this === self::Staff;
    }

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Staff => 'Staff',
            self::Adopter => 'Adopter',
        };
    }
}
