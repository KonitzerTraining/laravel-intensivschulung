<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\Fachbereich;
use Illuminate\Support\Collection;

// Kennzahlen für die Startseite – zeigt Collections mit Closures und Arrow Functions
// → Handbuch 7.2 „Collections mit Closures und Arrow Functions“
class BeschwerdeStatistik
{
    /**
     * Anzahl je Status, in der Reihenfolge des Enums, auch wenn ein Status 0-mal vorkommt.
     *
     * @return Collection<string, int>
     */
    public function anzahlJeStatus(): Collection
    {
        // pluck('anzahl', 'status'): ['eingegangen' => 12, ...] – gerechnet in der Datenbank
        $gezaehlt = Beschwerde::query()
            ->selectRaw('status, count(*) AS anzahl')
            ->groupBy('status')
            ->pluck('anzahl', 'status');

        // collect() + mapWithKeys: aus der Enum-Liste wird ['Eingegangen' => 12, ...]
        return collect(BeschwerdeStatus::cases())
            ->mapWithKeys(fn (BeschwerdeStatus $s) => [$s->label() => (int) ($gezaehlt[$s->value] ?? 0)]);
    }

    /**
     * Offene und überfällige Beschwerden je Fachbereich, die meisten Überfälligen zuerst.
     *
     * @return Collection<int, array{fachbereich: string, offen: int, ueberfaellig: int}>
     */
    public function lageJeFachbereich(): Collection
    {
        return Fachbereich::query()
            ->withCount([
                'beschwerden as offen' => fn ($q) => $q->offen(),
                'beschwerden as ueberfaellig' => fn ($q) => $q->ueberfaellig(),
            ])
            ->get()
            ->map(fn (Fachbereich $fb) => [
                'fachbereich' => $fb->name,
                'offen' => $fb->offen,
                'ueberfaellig' => $fb->ueberfaellig,
            ])
            ->sortByDesc('ueberfaellig')   // Collection sortiert im Speicher
            ->values();                    // Schlüssel neu durchnummerieren
    }

    // Klassische Closure mit use – zum Vergleich mit der Arrow Function fn () =>
    public function anteilUeberfaellig(): float
    {
        $offen = Beschwerde::offen()->count();
        if ($offen === 0) {
            return 0.0;
        }

        $ueberfaellig = Beschwerde::ueberfaellig()->count();
        $runden = function (float $wert) use ($offen): float {
            return round($wert / $offen * 100, 1);
        };

        return $runden($ueberfaellig);
    }
}
