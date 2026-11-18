<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Import\BestandImporter;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// Eigener Artisan-Befehl: php artisan bestand:importieren
// → Handbuch 10.5 „Daten übernehmen“
#[Signature('bestand:importieren')]
#[Description('Übernimmt Beschwerden aus der Bestandsdatenbank (MariaDB) nach PostgreSQL')]
class BestandImportieren extends Command
{
    // Der Importer wird per Dependency Injection übergeben
    public function handle(BestandImporter $importer): int
    {
        $ergebnis = $importer->importiere();

        $this->info("Übernommen: {$ergebnis->uebernommen}, übersprungen: {$ergebnis->uebersprungen}");

        return self::SUCCESS;
    }
}
