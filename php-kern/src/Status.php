<?php

declare(strict_types=1);

namespace Kern;

// Backed Enum: jeder Fall hat einen festen Wert (gut für Datenbankspalten)
enum Status: string
{
    case Eingegangen = 'eingegangen';
    case InPruefung = 'in_pruefung';
    case Erledigt = 'erledigt';

    public function label(): string
    {
        // match ist ein Ausdruck mit striktem Vergleich – wie switch-Ausdrücke in Java 17
        return match ($this) {
            self::Eingegangen => 'Eingegangen',
            self::InPruefung => 'In Prüfung',
            self::Erledigt => 'Erledigt',
        };
    }
}
