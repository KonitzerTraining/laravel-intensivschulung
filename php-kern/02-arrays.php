<?php

// PHP-Kern 2: Arrays – Liste und Map in einem Datentyp
// → Handbuch 2.3 „Arrays: Liste und Map in einem“
// Ausführen: php 02-arrays.php

declare(strict_types=1);

// Indiziertes Array – entspricht List<String> / list
$kanaele = ['online', 'telefon', 'email'];
$kanaele[] = 'brief';                     // anhängen wie list.append()
echo count($kanaele), PHP_EOL;            // 4

// Assoziatives Array – entspricht Map<String,Integer> / dict
$fristen = [
    'Straßenschaden' => 14,
    'Müll'           => 3,
    'Lärm'           => 7,
];
$fristen['Grünfläche'] = 21;

foreach ($fristen as $kategorie => $tage) {
    echo "$kategorie: $tage Tage", PHP_EOL;   // doppelte Anführungszeichen setzen Variablen ein
}

// Arrays sind WERTE, keine Referenzen: Zuweisung kopiert (anders als in Java/C#/Python!)
$kopie = $fristen;
$kopie['Müll'] = 1;
echo $fristen['Müll'], PHP_EOL;           // weiterhin 3

// Wichtige Funktionen – in Laravel meist durch Collections ersetzt (Kapitel 7)
$kurz = array_filter($fristen, fn (int $tage) => $tage <= 7);
$namen = array_keys($kurz);
echo implode(', ', $namen), PHP_EOL;      // Müll, Lärm

// Existenz prüfen: isset() ist false bei null, array_key_exists() nicht
var_dump(isset($fristen['Parken']));      // false

// Destrukturierung wie in Python: [$a, $b] = ...
[$erster, $zweiter] = $kanaele;
echo "$erster / $zweiter", PHP_EOL;
