<?php

declare(strict_types=1);

namespace App\Services\Import;

use Illuminate\Support\Facades\DB;

// Abstrakte Basisklasse nach dem Muster „Schablonenmethode“:
// der Ablauf steht hier fest, die Unterklassen liefern nur die Einzelschritte.
// → Handbuch 9.4 „Vererbung, abstrakte Klassen und Traits“
abstract class Importer
{
    /** @return iterable<mixed> Datensätze der Quelle */
    abstract protected function quelle(): iterable;

    // true = übernommen, false = übersprungen (z. B. schon vorhanden)
    abstract protected function uebernehme(mixed $datensatz): bool;

    // final: Unterklassen dürfen den Ablauf nicht verändern
    final public function importiere(): ImportErgebnis
    {
        $uebernommen = 0;
        $uebersprungen = 0;

        DB::transaction(function () use (&$uebernommen, &$uebersprungen): void {
            foreach ($this->quelle() as $datensatz) {
                $this->uebernehme($datensatz) ? $uebernommen++ : $uebersprungen++;
            }
        });

        return new ImportErgebnis($uebernommen, $uebersprungen);
    }
}
