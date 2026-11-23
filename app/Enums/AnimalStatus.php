<?php

namespace App\Enums;

enum AnimalStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Adopted = 'adopted';
    case Foster = 'foster';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Reserved => 'Reserved',
            self::Adopted => 'Adopted',
            self::Foster => 'Foster',
        };
    }
}
