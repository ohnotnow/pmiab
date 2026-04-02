<?php

namespace App\Enums;

enum RiskType: string
{
    case Risk = 'risk';
    case Issue = 'issue';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function colour(): string
    {
        return match ($this) {
            self::Risk => 'amber',
            self::Issue => 'red',
        };
    }
}
