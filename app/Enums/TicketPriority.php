<?php

namespace App\Enums;

enum TicketPriority: string
{
    case High = 'high';
    case Normal = 'normal';
    case Low = 'low';

    public function label(): string
    {
        return match($this) {
            self::High => 'High',
            self::Normal => 'Normal',
            self::Low => 'Low',
        };
    }
}
