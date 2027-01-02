<?php

namespace App\Enums;

enum DurationUnit: string
{
    case Hours = 'hours';
    case Days = 'days';

    public function max(): int
    {
        return match ($this) {
            self::Hours => 24,
            self::Days => 30,
        };
    }

    public function label(int $value): string
    {
        return $value.' '.match ($this) {
            self::Hours => $value === 1 ? 'hour' : 'hours',
            self::Days => $value === 1 ? 'day' : 'days',
        };
    }
}
