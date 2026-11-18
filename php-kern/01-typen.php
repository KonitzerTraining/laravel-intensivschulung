<?php

// PHP-Kern 1: Typen, strict_types und Vergleiche
// → Handbuch 2.2 „Typen und strict_types“
// Ausführen: php 01-typen.php

// Ohne diese Zeile wandelt PHP Werte stillschweigend um ("5" wird zu 5).
// Mit strict_types verhält sich PHP bei Funktionsaufrufen wie Java oder C#.
declare(strict_types=1);

// Funktion mit Parametertypen und Rückgabetyp – wie eine Methode in Java
function fristInTagen(int $tage, bool $eilig = false): int
{
    return $eilig ? intdiv($tage, 2) : $tage;
}

echo fristInTagen(14), PHP_EOL;          // 14
echo fristInTagen(14, eilig: true), PHP_EOL; // 7 – benannte Argumente (wie in Python)

// fristInTagen("14");  // TypeError, weil strict_types aktiv ist

// Nullable Typ: ?string heißt „string oder null“ (wie String? in C#)
function anrede(?string $name): string
{
    // ?? liefert den rechten Wert, wenn links null steht
    return 'Guten Tag ' . ($name ?? 'unbekannte Person');
}

echo anrede(null), PHP_EOL;

// Union Types: mehrere erlaubte Typen
function alsText(int|float $wert): string
{
    return number_format($wert, 2, ',', '.');
}

echo alsText(1234.5), PHP_EOL;            // 1.234,50

// == vergleicht nach Umwandlung, === vergleicht Wert UND Typ.
// In Fachanwendungen fast immer === verwenden.
var_dump('0' == false);   // true  – Überraschung!
var_dump('0' === false);  // false
var_dump(null == 0);      // true
var_dump(null === 0);     // false
