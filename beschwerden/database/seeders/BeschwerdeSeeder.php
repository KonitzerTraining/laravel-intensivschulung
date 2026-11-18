<?php

namespace Database\Seeders;

use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\Kategorie;
use Illuminate\Database\Seeder;

// 60 Beispielbeschwerden mit plausiblem Statusverlauf
// → Handbuch 5.3 „Seeder und Factories“
class BeschwerdeSeeder extends Seeder
{
    public function run(): void
    {
        $kategorien = Kategorie::all();

        // Passende Betreffe je Kategorie, damit die Beispieldaten realistisch wirken
        $betreffe = [
            'Straßenschaden' => ['Schlagloch vor dem Haus', 'Gehweg abgesackt', 'Bordstein beschädigt'],
            'Straßenbeleuchtung' => ['Straßenlaterne defekt', 'Laterne flackert die ganze Nacht'],
            'Verkehrszeichen' => ['Stoppschild verdreht', 'Ampel zu kurz für Fußgänger'],
            'Lärm' => ['Lärm durch Baustelle am Sonntag', 'Laute Musik nach 22 Uhr'],
            'Falschparken' => ['Falschparker in der Feuerwehrzufahrt', 'Gehweg dauerhaft zugeparkt'],
            'Verschmutzung' => ['Graffiti an der Schule', 'Hundekot auf dem Spielweg'],
            'Spielplatz' => ['Spielplatzgerät beschädigt', 'Sand im Sandkasten verschmutzt'],
            'Baumpflege' => ['Baum droht umzustürzen', 'Hecke ragt in den Radweg'],
            'Grünanlage' => ['Rasen im Stadtpark nicht gemäht', 'Parkbank zerbrochen'],
            'Müllabfuhr' => ['Mülltonnen nicht geleert', 'Biotonne beim Leeren beschädigt'],
            'Illegale Ablagerung' => ['Sperrmüll auf dem Gehweg', 'Altreifen am Waldrand'],
            'Wartezeit' => ['Lange Wartezeit im Bürgerbüro', 'Kein Termin vor Ablauf des Ausweises'],
            'Freundlichkeit' => ['Unfreundliche Auskunft am Telefon'],
            'Online-Dienste' => ['Online-Formular bricht ab', 'Terminbuchung funktioniert nicht'],
        ];

        // Statuspfade, die tatsächlich erlaubt sind (siehe BeschwerdeStatus::folgestatus())
        $pfade = [
            [],
            [BeschwerdeStatus::InPruefung],
            [BeschwerdeStatus::InPruefung, BeschwerdeStatus::InBearbeitung],
            [BeschwerdeStatus::InPruefung, BeschwerdeStatus::InBearbeitung, BeschwerdeStatus::Erledigt],
            [BeschwerdeStatus::Abgelehnt],
        ];

        // Bausteine für deutsche Beschreibungen statt Lorem ipsum
        $saetze = [
            'Das Problem besteht seit mehreren Tagen.', 'Ich habe es bereits telefonisch gemeldet, bisher ist nichts passiert.',
            'Besonders abends ist das gefährlich.', 'Auch die Nachbarn haben sich schon darüber geärgert.',
            'Ich bitte um eine kurze Rückmeldung, wann das behoben wird.', 'Kinder sind auf dem Schulweg betroffen.',
            'Fotos kann ich gern nachreichen.', 'Vielen Dank im Voraus für Ihre Mühe.',
        ];

        foreach (range(1, 60) as $i) {
            $kategorie = $kategorien->random();
            $beschwerde = Beschwerde::factory()
                ->for($kategorie)
                ->create([
                    'betreff' => fake()->randomElement($betreffe[$kategorie->name] ?? ['Allgemeine Beschwerde']),
                    'beschreibung' => implode(' ', fake()->randomElements($saetze, 3)),
                ]);

            // Erster Eintrag im Verlauf zum Eingangszeitpunkt (nicht zum Zeitpunkt des Seedens)
            $beschwerde->statuswechsel()->create([
                'nach_status' => BeschwerdeStatus::Eingegangen,
                'bemerkung' => 'Beschwerde erfasst',
                'created_at' => $beschwerde->eingegangen_am,
            ]);

            $zeitpunkt = $beschwerde->eingegangen_am;
            foreach (fake()->randomElement($pfade) as $status) {
                $zeitpunkt = $zeitpunkt->addHours(fake()->numberBetween(4, 96));
                $beschwerde->statuswechsel()->create([
                    'von_status' => $beschwerde->status,
                    'nach_status' => $status,
                    'created_at' => min($zeitpunkt, now()),
                ]);
                $beschwerde->status = $status;
                $beschwerde->abgeschlossen_am = $status->istAbgeschlossen() ? min($zeitpunkt, now()) : null;
            }
            $beschwerde->save();
        }
    }
}
