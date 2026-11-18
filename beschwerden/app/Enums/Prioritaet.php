<?php

declare(strict_types=1);

namespace App\Enums;

// → Handbuch 6.4 „Casts mit Enums“
enum Prioritaet: string
{
    case Niedrig = 'niedrig';
    case Normal = 'normal';
    case Hoch = 'hoch';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    /** @return array<string, string> */
    public static function optionen(): array
    {
        return array_combine(
            array_map(fn (self $p) => $p->value, self::cases()),
            array_map(fn (self $p) => $p->label(), self::cases()),
        );
    }
}
