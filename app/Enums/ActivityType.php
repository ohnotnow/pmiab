<?php

namespace App\Enums;

enum ActivityType: string
{
    case StatusChange = 'status_change';
    case Note = 'note';
    case Decision = 'decision';
    case Comment = 'comment';

    public function label(): string
    {
        return match ($this) {
            self::StatusChange => 'Status Change',
            default => ucfirst($this->value),
        };
    }

    public function colour(): string
    {
        return match ($this) {
            self::StatusChange => 'sky',
            self::Note, self::Comment => 'zinc',
            self::Decision => 'violet',
        };
    }
}
