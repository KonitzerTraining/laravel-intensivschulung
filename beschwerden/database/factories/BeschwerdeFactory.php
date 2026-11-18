<?php

namespace Database\Factories;

use App\Enums\BeschwerdeStatus;
use App\Enums\Eingangskanal;
use App\Enums\Prioritaet;
use App\Models\Beschwerde;
use App\Models\Kategorie;
use Illuminate\Database\Eloquent\Factories\Factory;

// → Handbuch 5.3 „Seeder und Factories“
/** @extends Factory<Beschwerde> */
class BeschwerdeFactory extends Factory
{
    private const BETREFFE = [
        'Schlagloch vor dem Haus', 'Straßenlaterne defekt', 'Lärm durch Baustelle am Sonntag',
        'Mülltonnen nicht geleert', 'Sperrmüll auf dem Gehweg', 'Spielplatzgerät beschädigt',
        'Hecke ragt in den Radweg', 'Lange Wartezeit im Bürgerbüro', 'Falschparker in der Feuerwehrzufahrt',
        'Ampel zu kurz für Fußgänger', 'Graffiti an der Schule', 'Baum droht umzustürzen',
    ];

    public function definition(): array
    {
        $anonym = fake()->boolean(25);

        return [
            'betreff' => fake()->randomElement(self::BETREFFE),
            'beschreibung' => fake()->paragraphs(2, true),
            'ort' => fake()->streetAddress(),
            'eingangskanal' => fake()->randomElement(Eingangskanal::cases()),
            'prioritaet' => fake()->randomElement([Prioritaet::Normal, Prioritaet::Normal, Prioritaet::Hoch, Prioritaet::Niedrig]),
            'kategorie_id' => Kategorie::factory(),
            'buerger_name' => $anonym ? null : fake()->name(),
            'buerger_email' => $anonym ? null : fake()->safeEmail(),
            'rueckmeldung_erwuenscht' => ! $anonym && fake()->boolean(),
            'eingegangen_am' => fake()->dateTimeBetween('-60 days', 'now'),
        ];
    }

    public function anonym(): static
    {
        return $this->state([
            'buerger_name' => null,
            'buerger_email' => null,
            'buerger_telefon' => null,
            'rueckmeldung_erwuenscht' => false,
        ]);
    }

    // status ist nicht „fillable“ – deshalb nach dem Erzeugen direkt setzen
    public function mitStatus(BeschwerdeStatus $status): static
    {
        return $this->afterMaking(function (Beschwerde $b) use ($status): void {
            $b->status = $status;
            if ($status->istAbgeschlossen()) {
                $b->abgeschlossen_am = now();
            }
        });
    }

    // Frist liegt in der Vergangenheit, Beschwerde noch offen
    public function ueberfaellig(): static
    {
        return $this->state([
            'eingegangen_am' => now()->subDays(40),
        ])->afterMaking(function (Beschwerde $b): void {
            $b->frist_bis = now()->subDays(5)->toDateString();
        });
    }
}
