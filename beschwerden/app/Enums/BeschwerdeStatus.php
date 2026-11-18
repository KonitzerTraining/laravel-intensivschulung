<?php

declare(strict_types=1);

namespace App\Enums;

use App\Exceptions\UngueltigerStatuswechsel;

// Status einer Beschwerde als Backed Enum – in der Datenbank steht der String-Wert
// → Handbuch 6.4 „Casts mit Enums“
enum BeschwerdeStatus: string
{
    case Eingegangen = 'eingegangen';
    case InPruefung = 'in_pruefung';
    case InBearbeitung = 'in_bearbeitung';
    case Erledigt = 'erledigt';
    case Abgelehnt = 'abgelehnt';

    public function label(): string
    {
        return match ($this) {
            self::Eingegangen => 'Eingegangen',
            self::InPruefung => 'In Prüfung',
            self::InBearbeitung => 'In Bearbeitung',
            self::Erledigt => 'Erledigt',
            self::Abgelehnt => 'Abgelehnt',
        };
    }

    // Bootstrap-Farbe für die Statusanzeige; Text-Bg-Klassen halten den Kontrast ein
    public function farbe(): string
    {
        return match ($this) {
            self::Eingegangen => 'secondary',
            self::InPruefung => 'info',
            self::InBearbeitung => 'primary',
            self::Erledigt => 'success',
            self::Abgelehnt => 'dark',
        };
    }

    /**
     * Erlaubte Folgestatus – das ist der Statusverlauf als Zustandsautomat.
     *
     * @return list<self>
     */
    public function folgestatus(): array
    {
        return match ($this) {
            self::Eingegangen => [self::InPruefung, self::Abgelehnt],
            self::InPruefung => [self::InBearbeitung, self::Abgelehnt],
            self::InBearbeitung => [self::Erledigt, self::InPruefung],
            self::Erledigt, self::Abgelehnt => [],
        };
    }

    public function kannWechselnZu(self $ziel): bool
    {
        // in_array mit true = strikter Vergleich (===)
        return in_array($ziel, $this->folgestatus(), true);
    }

    public function istAbgeschlossen(): bool
    {
        return $this === self::Erledigt || $this === self::Abgelehnt;
    }

    // Wirft eine fachliche Exception, statt still falsche Daten zu speichern
    // → Handbuch 7.4 „Exceptions und Fehlerbehandlung“
    public function pruefeWechselZu(self $ziel): void
    {
        if (! $this->kannWechselnZu($ziel)) {
            throw UngueltigerStatuswechsel::von($this, $ziel);
        }
    }

    /**
     * Für Auswahllisten: ['eingegangen' => 'Eingegangen', ...]
     *
     * @return array<string, string>
     */
    public static function optionen(): array
    {
        $optionen = [];
        foreach (self::cases() as $fall) {
            $optionen[$fall->value] = $fall->label();
        }

        return $optionen;
    }
}
