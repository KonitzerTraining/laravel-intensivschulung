<?php

declare(strict_types=1);

namespace Tests\Feature\Tabelle;

use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\Kategorie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// → Handbuch 13 „Tabellen“
class BeschwerdeTabelleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->alsLeitung();
    }

    public function test_tabelle_blaettert_in_seiten(): void
    {
        Beschwerde::factory()->count(config('beschwerden.pro_seite') + 3)->create();

        $this->get(route('beschwerden.index'))
            ->assertOk()
            ->assertSee('Seite 1 von 2')
            ->assertSee('page=2', false);
    }

    public function test_suche_findet_betreff_ohne_gross_kleinschreibung(): void
    {
        Beschwerde::factory()->create(['betreff' => 'Laterne im Parkweg defekt']);
        Beschwerde::factory()->create(['betreff' => 'Müll am Glascontainer']);

        $this->get(route('beschwerden.index', ['q' => 'LATERNE']))
            ->assertSee('Laterne im Parkweg defekt')
            ->assertDontSee('Müll am Glascontainer');
    }

    public function test_prozentzeichen_in_der_suche_ist_kein_platzhalter(): void
    {
        Beschwerde::factory()->create(['betreff' => 'Irgendwas']);

        $this->get(route('beschwerden.index', ['q' => '%']))->assertSee('0 Beschwerden gefunden');
    }

    public function test_filter_nach_status_und_kategorie(): void
    {
        $kategorie = Kategorie::factory()->create();
        $treffer = Beschwerde::factory()->for($kategorie)->mitStatus(BeschwerdeStatus::InPruefung)->create();
        Beschwerde::factory()->for($kategorie)->create();
        Beschwerde::factory()->mitStatus(BeschwerdeStatus::InPruefung)->create();

        $this->get(route('beschwerden.index', ['status' => 'in_pruefung', 'kategorie_id' => $kategorie->id]))
            ->assertSee('1 Beschwerden gefunden')
            ->assertSee($treffer->aktenzeichen);
    }

    public function test_sortierung_nach_frist_aufsteigend(): void
    {
        $spaet = Beschwerde::factory()->create(['eingegangen_am' => now()->subDay()]);
        $frueh = Beschwerde::factory()->create(['eingegangen_am' => now()->subDays(30)]);

        $this->get(route('beschwerden.index', ['sort' => 'frist_bis', 'richtung' => 'asc']))
            ->assertSeeInOrder([$frueh->aktenzeichen, $spaet->aktenzeichen])
            ->assertSee('aria-sort="ascending"', false);
    }

    public function test_unbekannte_sortierspalte_wird_ignoriert(): void
    {
        Beschwerde::factory()->create();

        // Versuch, SQL über den Spaltennamen einzuschleusen – fällt auf die Standardsortierung zurück
        $this->get(route('beschwerden.index', ['sort' => 'id; DROP TABLE beschwerden']))->assertOk();
        $this->assertDatabaseCount('beschwerden', 1);
    }

    public function test_filter_bleiben_beim_blaettern_erhalten(): void
    {
        Beschwerde::factory()->count(config('beschwerden.pro_seite') + 1)->create(['betreff' => 'Lärm']);

        $this->get(route('beschwerden.index', ['q' => 'Lärm']))
            ->assertSee('q=L%C3%A4rm&amp;page=2', false);
    }
}
