<?php

namespace App\Enums;

enum AnimalGender: string
{
    case Male = 'male';
    case Female = 'female';

    public function label(): string
    {
        return match ($this) {
            self::Male => 'Jantan',
            self::Female => 'Betina',
        };
    }
}
