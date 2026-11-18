<?php

declare(strict_types=1);

namespace App\Enums;

// Wie kam die Beschwerde zur Verwaltung?
// → Handbuch 6.4 „Casts mit Enums“
enum Eingangskanal: string
{
    case Online = 'online';
    case Telefon = 'telefon';
    case Email = 'email';
    case Brief = 'brief';
    case Persoenlich = 'persoenlich';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'Online-Formular',
            self::Telefon => 'Telefon',
            self::Email => 'E-Mail',
            self::Brief => 'Brief',
            self::Persoenlich => 'Persönlich',
        };
    }

    /** @return array<string, string> */
    public static function optionen(): array
    {
        return array_combine(
            array_map(fn (self $k) => $k->value, self::cases()),
            array_map(fn (self $k) => $k->label(), self::cases()),
        );
    }
}
