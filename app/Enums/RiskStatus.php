<?php

namespace App\Enums;

enum RiskStatus: string
{
    case Open = 'open';
    case Mitigating = 'mitigating';
    case Closed = 'closed';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function colour(): string
    {
        return match ($this) {
            self::Open => 'red',
            self::Mitigating => 'amber',
            self::Closed => 'green',
        };
    }
}
