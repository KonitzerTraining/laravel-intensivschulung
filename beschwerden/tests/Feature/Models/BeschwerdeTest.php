<?php

declare(strict_types=1);

namespace Tests\Feature\Models;

use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\Fachbereich;
use App\Models\Kategorie;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

// Datenbanktests: RefreshDatabase migriert einmal und rollt nach jedem Test zurück
// → Handbuch 8.4 „Datenbanktests mit RefreshDatabase“
class BeschwerdeTest extends TestCase
{
    use RefreshDatabase;

    public function test_neue_beschwerde_erhaelt_aktenzeichen_aus_der_sequenz(): void
    {
        $beschwerde = Beschwerde::factory()->create(['eingegangen_am' => '2026-12-15 09:30:00']);

        $this->assertMatchesRegularExpression('/^BES-2026-\d{5}$/', $beschwerde->aktenzeichen);
    }

    public function test_aktenzeichen_sind_eindeutig_und_aufsteigend(): void
    {
        [$erste, $zweite] = Beschwerde::factory()->count(2)->create()->all();

        $this->assertNotSame($erste->aktenzeichen, $zweite->aktenzeichen);
        $this->assertLessThan(substr($zweite->aktenzeichen, -5), substr($erste->aktenzeichen, -5));
    }

    public function test_fachbereich_und_frist_kommen_aus_der_kategorie(): void
    {
        $kategorie = Kategorie::factory()->create(['frist_tage' => 7]);

        $beschwerde = Beschwerde::factory()->for($kategorie)->create(['eingegangen_am' => '2026-12-14 10:00:00']);

        $this->assertTrue($beschwerde->fachbereich->is($kategorie->fachbereich));
        $this->assertSame('2026-12-21', $beschwerde->frist_bis->toDateString());
    }

    public function test_neue_beschwerde_startet_im_status_eingegangen(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        // Cast: aus dem String in der Datenbank wird wieder das Enum
        $this->assertSame(BeschwerdeStatus::Eingegangen, $beschwerde->fresh()->status);
    }

    public function test_scope_ueberfaellig_findet_nur_offene_mit_abgelaufener_frist(): void
    {
        Carbon::setTestNow('2026-12-15 12:00:00');

        $ueberfaellig = Beschwerde::factory()->ueberfaellig()->create();
        Beschwerde::factory()->ueberfaellig()->mitStatus(BeschwerdeStatus::Erledigt)->create();
        Beschwerde::factory()->create(['eingegangen_am' => now()]);

        $gefunden = Beschwerde::ueberfaellig()->pluck('id');

        $this->assertEquals([$ueberfaellig->id], $gefunden->all());
        $this->assertTrue($ueberfaellig->ist_ueberfaellig);
    }

    public function test_kategorie_mit_beschwerden_kann_nicht_geloescht_werden(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        // Der Fremdschlüssel (restrictOnDelete) verhindert verwaiste Beschwerden
        $this->expectException(QueryException::class);
        $beschwerde->kategorie->delete();
    }

    public function test_check_constraint_verhindert_ungueltigen_status(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        $this->expectException(QueryException::class);
        \DB::table('beschwerden')->where('id', $beschwerde->id)->update(['status' => 'verschollen']);
    }

    public function test_fachbereich_zaehlt_seine_beschwerden(): void
    {
        $fachbereich = Fachbereich::factory()->create();
        $kategorie = Kategorie::factory()->for($fachbereich)->create();
        Beschwerde::factory()->count(3)->for($kategorie)->create();

        $this->assertSame(3, $fachbereich->beschwerden()->count());
        $this->assertSame(3, Fachbereich::withCount('beschwerden')->find($fachbereich->id)->beschwerden_count);
    }
}
