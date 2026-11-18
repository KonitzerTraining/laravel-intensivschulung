<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\NeueBeschwerde;
use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Service-Klasse: die Fachlogik liegt hier – nicht im Controller und nicht in der View.
// Controller, Artisan-Befehle und API rufen dieselben Methoden auf.
// → Handbuch 9.2 „Service-Klassen und Dependency Injection“
class BeschwerdeService
{
    // Erfassen = Beschwerde anlegen + ersten Eintrag im Statusverlauf schreiben.
    // Beides in einer Transaktion: entweder alles oder nichts.
    // → Handbuch 6.8 „Transaktionen“
    public function erfassen(NeueBeschwerde $daten, ?User $erfasstVon = null): Beschwerde
    {
        return DB::transaction(function () use ($daten, $erfasstVon): Beschwerde {
            $beschwerde = Beschwerde::create($daten->alsSpalten());

            $beschwerde->statuswechsel()->create([
                'von_status' => null,
                'nach_status' => BeschwerdeStatus::Eingegangen,
                'user_id' => $erfasstVon?->id,
                'bemerkung' => 'Beschwerde erfasst',
            ]);

            return $beschwerde;
        });
    }

    // Statuswechsel nur entlang der erlaubten Übergänge (sonst UngueltigerStatuswechsel)
    public function statusWechseln(
        Beschwerde $beschwerde,
        BeschwerdeStatus $neuerStatus,
        ?User $durch = null,
        ?string $bemerkung = null,
    ): Beschwerde {
        $beschwerde->status->pruefeWechselZu($neuerStatus);

        return DB::transaction(function () use ($beschwerde, $neuerStatus, $durch, $bemerkung): Beschwerde {
            $beschwerde->statuswechsel()->create([
                'von_status' => $beschwerde->status,
                'nach_status' => $neuerStatus,
                'user_id' => $durch?->id,
                'bemerkung' => $bemerkung,
            ]);

            $beschwerde->status = $neuerStatus;
            $beschwerde->abgeschlossen_am = $neuerStatus->istAbgeschlossen() ? now() : null;
            $beschwerde->save();

            return $beschwerde;
        });
    }
}
