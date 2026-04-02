<?php

namespace App\Enums;

enum TShirtSize: string
{
    case Small = 'small';
    case Medium = 'medium';
    case Large = 'large';
    case ExtraLarge = 'extra_large';

    public function label(): string
    {
        return match ($this) {
            self::ExtraLarge => 'Extra Large',
            default => ucfirst($this->value),
        };
    }

    public function colour(): string
    {
        return match ($this) {
            self::Small => 'green',
            self::Medium => 'sky',
            self::Large => 'amber',
            self::ExtraLarge => 'red',
        };
    }
}
