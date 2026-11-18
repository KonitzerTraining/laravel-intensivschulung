<?php

namespace Database\Seeders;

use App\Models\Fachbereich;
use Illuminate\Database\Seeder;

// Feste Stammdaten der Musterstadt: Fachbereiche mit ihren Kategorien und Fristen
// → Handbuch 5.3 „Seeder und Factories“
class StammdatenSeeder extends Seeder
{
    /** @var array<string, array{0: string, 1: array<string, int>}> */
    private const STAMMDATEN = [
        '66' => ['Tiefbauamt', ['Straßenschaden' => 14, 'Straßenbeleuchtung' => 7, 'Verkehrszeichen' => 10]],
        '32' => ['Ordnungsamt', ['Lärm' => 7, 'Falschparken' => 3, 'Verschmutzung' => 5]],
        '67' => ['Grünflächenamt', ['Spielplatz' => 14, 'Baumpflege' => 21, 'Grünanlage' => 21]],
        '70' => ['Abfallwirtschaft', ['Müllabfuhr' => 3, 'Illegale Ablagerung' => 5]],
        '10' => ['Bürgerservice', ['Wartezeit' => 10, 'Freundlichkeit' => 10, 'Online-Dienste' => 14]],
    ];

    public function run(): void
    {
        foreach (self::STAMMDATEN as $kuerzel => [$name, $kategorien]) {
            // firstOrCreate: Seeder kann mehrfach laufen, ohne Dubletten zu erzeugen
            $fachbereich = Fachbereich::firstOrCreate(
                ['kuerzel' => (string) $kuerzel],
                ['name' => $name, 'email' => 'fb'.$kuerzel.'@musterstadt.test'],
            );

            foreach ($kategorien as $kategorie => $fristTage) {
                $fachbereich->kategorien()->firstOrCreate(
                    ['name' => $kategorie],
                    ['frist_tage' => $fristTage],
                );
            }
        }
    }
}
