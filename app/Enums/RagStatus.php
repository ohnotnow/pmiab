<?php

namespace App\Enums;

enum RagStatus: string
{
    case Red = 'red';
    case Amber = 'amber';
    case Green = 'green';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function colour(): string
    {
        return $this->value;
    }
}
