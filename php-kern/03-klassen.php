<?php

// PHP-Kern 3: Klassen, Interfaces, Sichtbarkeit
// → Handbuch 2.4 „Klassen und Interfaces“
// Ausführen: php 03-klassen.php

declare(strict_types=1);

interface HatAktenzeichen
{
    public function aktenzeichen(): string;
}

final class Beschwerde implements HatAktenzeichen
{
    // Konstante der Klasse (wie static final)
    public const PREFIX = 'BES';

    private string $status = 'eingegangen';

    // Constructor Property Promotion: Parameter werden direkt zu Eigenschaften
    public function __construct(
        private readonly int $nummer,
        public readonly string $betreff,
    ) {
    }

    public function aktenzeichen(): string
    {
        // sprintf wie String.format in Java
        return sprintf('%s-%05d', self::PREFIX, $this->nummer);
    }

    public function status(): string
    {
        return $this->status;
    }

    public function inBearbeitungNehmen(): void
    {
        $this->status = 'in_bearbeitung';
    }
}

$beschwerde = new Beschwerde(42, 'Schlagloch in der Hauptstraße');
$beschwerde->inBearbeitungNehmen();       // -> statt . für Methodenaufrufe

echo $beschwerde->aktenzeichen(), ': ', $beschwerde->betreff, PHP_EOL;
echo $beschwerde->status(), PHP_EOL;

// $beschwerde->betreff = 'anders';  // Error: readonly
var_dump($beschwerde instanceof HatAktenzeichen);   // true
