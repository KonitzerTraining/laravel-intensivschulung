<?php

declare(strict_types=1);

namespace App\Models\Bestand;

use App\Enums\BeschwerdeStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Connection;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

// Eloquent-Modell für eine Tabelle des Altsystems, ohne das Schema zu ändern:
// eigene Verbindung, eigener Tabellenname, eigener Primärschlüssel, keine Zeitstempel.
// → Handbuch 10.3 „Legacy-Schemata auf Eloquent abbilden“
/**
 * Spalten des Altsystems
 *
 * @property int $LFD_NR
 * @property CarbonImmutable $EINGANG
 * @property string $BETREFF
 * @property string|null $TEXT_LANG
 * @property string $AMT_KZ
 * @property string $KAT_TXT
 * @property string $STAT
 * @property string|null $MELDER
 * @property-read BeschwerdeStatus $status
 * @property-read string $titel
 */
#[Connection('bestand')]
#[Table('BESCHW_ALT', key: 'LFD_NR', incrementing: false, timestamps: false)]
class AltBeschwerde extends Model
{
    protected function casts(): array
    {
        return ['EINGANG' => 'immutable_date'];
    }

    // Statuscode des Altsystems → Status der neuen Anwendung
    /** @return Attribute<BeschwerdeStatus, never> */
    protected function status(): Attribute
    {
        return Attribute::get(fn (): BeschwerdeStatus => $this->statusAusCode($this->STAT));
    }

    private function statusAusCode(string $code): BeschwerdeStatus
    {
        return match ($code) {
            'E' => BeschwerdeStatus::Erledigt,
            'A' => BeschwerdeStatus::Abgelehnt,
            default => BeschwerdeStatus::Eingegangen,
        };
    }

    // Lesbarer Name für die kryptische Spalte.
    // Achtung: Ein Accessor betreff() ginge nicht – PHP unterscheidet bei Methodennamen
    // keine Groß-/Kleinschreibung, betreff() und BETREFF wären für Eloquent dasselbe.
    /** @return Attribute<string, never> */
    protected function titel(): Attribute
    {
        return Attribute::get(fn (): string => trim((string) $this->getAttributeFromArray('BETREFF')));
    }
}
