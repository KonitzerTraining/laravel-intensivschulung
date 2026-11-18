<?php

// PHP-Kern 4: Namespaces, Composer und Autoloading nach PSR-4
// → Handbuch 2.5 „Namespaces, Composer und PSR-4“
// Vorher einmal: composer dump-autoload   (erzeugt vendor/autoload.php)
// Ausführen:     php 04-autoload.php

declare(strict_types=1);

// Composer lädt Klassen bei Bedarf: Namespace Kern\ → Ordner src/
require __DIR__ . '/vendor/autoload.php';

use Kern\Kategorie;
use Kern\Status;

$kategorie = new Kategorie('Straßenschaden', fristTage: 14);
echo $kategorie->name, ' – Frist ', $kategorie->fristTage, ' Tage', PHP_EOL;

// Enums (seit PHP 8.1) – wie enum in Java/C#
$status = Status::InPruefung;
echo $status->value, ' → ', $status->label(), PHP_EOL;
