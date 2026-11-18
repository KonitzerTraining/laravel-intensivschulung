<?php

declare(strict_types=1);

namespace App\Services\Import;

use App\Enums\Eingangskanal;
use App\Models\Beschwerde;
use App\Models\Bestand\AltBeschwerde;
use App\Models\Fachbereich;
use App\Models\Kategorie;

// Übernimmt Beschwerden aus dem Altsystem (MariaDB) nach PostgreSQL.
// Mehrfach ausführbar: schon übernommene Datensätze werden übersprungen.
// → Handbuch 10.5 „Daten übernehmen“
class BestandImporter extends Importer
{
    protected function quelle(): iterable
    {
        // lazy() lädt in Blöcken – auch 100 000 Altdatensätze passen so in den Speicher
        return AltBeschwerde::query()->orderBy('LFD_NR')->lazy(500);
    }

    protected function uebernehme(mixed $datensatz): bool
    {
        /** @var AltBeschwerde $datensatz */
        // Abfrage in der jsonb-Spalte: zusatzdaten->alt_lfd_nr
        if (Beschwerde::where('zusatzdaten->alt_lfd_nr', $datensatz->LFD_NR)->exists()) {
            return false;
        }

        $fachbereich = Fachbereich::where('kuerzel', $datensatz->AMT_KZ)->firstOrFail();
        $kategorie = Kategorie::firstOrCreate(
            ['name' => $datensatz->KAT_TXT],
            ['fachbereich_id' => $fachbereich->id],
        );

        $beschwerde = new Beschwerde([
            'betreff' => $datensatz->titel,
            'beschreibung' => $datensatz->TEXT_LANG ?: '(ohne Beschreibung im Altsystem)',
            'eingangskanal' => Eingangskanal::Brief,
            'kategorie_id' => $kategorie->id,
            'fachbereich_id' => $fachbereich->id,
            'buerger_name' => $datensatz->MELDER,
            'eingegangen_am' => $datensatz->EINGANG,
            'zusatzdaten' => ['alt_lfd_nr' => $datensatz->LFD_NR, 'quelle' => 'BESCHW_ALT'],
        ]);
        $beschwerde->status = $datensatz->status;
        $beschwerde->abgeschlossen_am = $datensatz->status->istAbgeschlossen() ? $datensatz->EINGANG : null;
        $beschwerde->save();

        return true;
    }
}
