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

        // Statuspfade, die tatsächlich erlaubt sind (siehe BeschwerdeStatus::folgestatus())
        $pfade = [
            [],
            [BeschwerdeStatus::InPruefung],
            [BeschwerdeStatus::InPruefung, BeschwerdeStatus::InBearbeitung],
            [BeschwerdeStatus::InPruefung, BeschwerdeStatus::InBearbeitung, BeschwerdeStatus::Erledigt],
            [BeschwerdeStatus::Abgelehnt],
        ];

        foreach (range(1, 60) as $i) {
            $beschwerde = Beschwerde::factory()
                ->for($kategorien->random())
                ->create();

            $beschwerde->statuswechsel()->create(['nach_status' => BeschwerdeStatus::Eingegangen]);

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
