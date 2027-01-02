<?php

namespace App\Enums;

enum PayType: string
{
    case Fixed = 'fixed';
    case Daily = 'daily';
    case Hourly = 'hourly';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Fixed pay',
            self::Daily => 'Daily rate',
            self::Hourly => 'Hourly rate',
        };
    }

    public function unit(): string
    {
        return match ($this) {
            self::Fixed => 'per worker',
            self::Daily => 'per day',
            self::Hourly => 'per hour',
        };
    }
}
