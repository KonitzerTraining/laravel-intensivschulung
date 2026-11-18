<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\Fachbereich;
use App\Services\Import\BestandImporter;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

// Die Bestandsdatenbank wird im Test durch SQLite im Speicher ersetzt –
// das Modell AltBeschwerde merkt davon nichts, es kennt nur den Verbindungsnamen „bestand“.
// → Handbuch 10.5 „Daten übernehmen“
class BestandImporterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['database.connections.bestand' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        DB::purge('bestand');

        Schema::connection('bestand')->create('BESCHW_ALT', function (Blueprint $t) {
            $t->integer('LFD_NR')->primary();
            $t->date('EINGANG');
            $t->string('BETREFF');
            $t->text('TEXT_LANG')->nullable();
            $t->string('AMT_KZ', 2);
            $t->string('KAT_TXT');
            $t->string('STAT', 1);
            $t->string('MELDER')->nullable();
        });

        DB::connection('bestand')->table('BESCHW_ALT')->insert([
            ['LFD_NR' => 1, 'EINGANG' => '2025-03-04', 'BETREFF' => ' Schlagloch ', 'TEXT_LANG' => 'Tief', 'AMT_KZ' => '66', 'KAT_TXT' => 'Straßenschaden', 'STAT' => 'E', 'MELDER' => null],
            ['LFD_NR' => 2, 'EINGANG' => '2025-05-21', 'BETREFF' => 'Lärm', 'TEXT_LANG' => null, 'AMT_KZ' => '66', 'KAT_TXT' => 'Neue Kategorie', 'STAT' => 'O', 'MELDER' => 'Jens Albrecht'],
        ]);

        Fachbereich::factory()->create(['kuerzel' => '66']);
    }

    public function test_importiert_und_wandelt_statuscodes_um(): void
    {
        $ergebnis = app(BestandImporter::class)->importiere();

        $this->assertSame(2, $ergebnis->uebernommen);
        $erste = Beschwerde::where('zusatzdaten->alt_lfd_nr', 1)->sole();
        $this->assertSame('Schlagloch', $erste->betreff);
        $this->assertSame(BeschwerdeStatus::Erledigt, $erste->status);
        $this->assertSame('2025-03-04', $erste->eingegangen_am->toDateString());
    }

    public function test_zweiter_lauf_ueberspringt_vorhandene(): void
    {
        app(BestandImporter::class)->importiere();
        $ergebnis = app(BestandImporter::class)->importiere();

        $this->assertSame(0, $ergebnis->uebernommen);
        $this->assertSame(2, $ergebnis->uebersprungen);
        $this->assertDatabaseCount('beschwerden', 2);
    }

    public function test_unbekannte_kategorie_wird_angelegt(): void
    {
        app(BestandImporter::class)->importiere();

        $this->assertDatabaseHas('kategorien', ['name' => 'Neue Kategorie']);
    }
}
