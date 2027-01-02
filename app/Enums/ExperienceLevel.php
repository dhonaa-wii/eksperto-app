<?php

namespace App\Enums;

enum ExperienceLevel: string
{
    case None = 'none';
    case Some = 'some';
    case Experienced = 'experienced';

    public function label(): string
    {
        return match ($this) {
            self::None => 'No experience needed',
            self::Some => 'Some experience',
            self::Experienced => 'Experienced',
        };
    }
}
