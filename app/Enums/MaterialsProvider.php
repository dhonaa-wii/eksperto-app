<?php

namespace App\Enums;

enum MaterialsProvider: string
{
    case Employer = 'employer';
    case Worker = 'worker';
    case NoneNeeded = 'none_needed';

    public function label(): string
    {
        return match ($this) {
            self::Employer => 'Employer provides',
            self::Worker => 'Worker brings',
            self::NoneNeeded => 'None needed',
        };
    }
}
