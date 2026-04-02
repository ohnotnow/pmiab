<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case OnHold = 'on_hold';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::OnHold => 'On Hold',
            default => ucfirst($this->value),
        };
    }

    public function colour(): string
    {
        return match ($this) {
            self::Draft => 'zinc',
            self::Active => 'green',
            self::OnHold => 'amber',
            self::Completed => 'blue',
            self::Cancelled => 'red',
        };
    }
}
