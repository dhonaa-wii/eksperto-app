<?php

namespace App\Enums;

enum WorkSetup: string
{
    case Onsite = 'onsite';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::Onsite => 'On-site',
            self::Online => 'Online',
        };
    }
}
