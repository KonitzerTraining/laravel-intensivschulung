<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;

// Trait: wiederverwendbarer Baustein, den mehrere Klassen einmischen können
// (ähnlich Default-Methoden in Java-Interfaces oder Mixins in Python)
// → Handbuch 9.4 „Vererbung, abstrakte Klassen und Traits“
trait HatAktenzeichen
{
    // Laravel ruft boot<TraitName>() automatisch auf, wenn das Modell startet
    protected static function bootHatAktenzeichen(): void
    {
        static::creating(function (self $modell): void {
            $jahr = ($modell->eingegangen_am ?? now())->year;
            $modell->aktenzeichen ??= static::naechstesAktenzeichen($jahr);
        });
    }

    // nextval() holt die nächste Nummer – auch bei parallelen Zugriffen eindeutig
    // → Handbuch 6.6 „Model-Events und Aktenzeichen“
    public static function naechstesAktenzeichen(int $jahr): string
    {
        $nummer = DB::selectOne("SELECT nextval('beschwerden_aktenzeichen_seq') AS nr")->nr;

        return sprintf('%s-%d-%05d', config('beschwerden.aktenzeichen_prefix'), $jahr, $nummer);
    }
}
