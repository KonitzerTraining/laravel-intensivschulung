<?php

declare(strict_types=1);

namespace Tests\Feature\Masken;

use App\Models\Beschwerde;
use App\Models\Kategorie;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// HTTP-Tests für die Eingabemasken
// → Handbuch 12.2 „Form Requests und Validierungsregeln“
class BeschwerdeMaskeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->alsLeitung();   // seit Tag 4 sind alle Seiten nur nach Anmeldung erreichbar
    }

    /** @return array<string, mixed> */
    private function gueltigeDaten(array $abweichend = []): array
    {
        return array_merge([
            'betreff' => 'Schlagloch in der Hauptstraße',
            'beschreibung' => 'Tiefes Loch vor Hausnummer 12.',
            'kategorie_id' => Kategorie::factory()->create()->id,
            'eingangskanal' => 'online',
            'prioritaet' => 'normal',
        ], $abweichend);
    }

    public function test_maske_zeigt_kategorien_gruppiert_nach_fachbereich(): void
    {
        $kategorie = Kategorie::factory()->create(['name' => 'Straßenschaden']);

        $this->get(route('beschwerden.create'))
            ->assertOk()
            ->assertSee('<optgroup label="'.$kategorie->fachbereich->name.'">', false)
            ->assertSee('Straßenschaden');
    }

    public function test_gueltige_eingabe_speichert_und_leitet_weiter(): void
    {
        $antwort = $this->post(route('beschwerden.store'), $this->gueltigeDaten());

        $beschwerde = Beschwerde::sole();
        $antwort->assertRedirect(route('beschwerden.show', $beschwerde))
            ->assertSessionHas('erfolg');
        $this->assertSame('Schlagloch in der Hauptstraße', $beschwerde->betreff);
    }

    public function test_pflichtfelder_werden_geprueft(): void
    {
        $this->from(route('beschwerden.create'))
            ->post(route('beschwerden.store'), [])
            ->assertRedirect(route('beschwerden.create'))
            ->assertSessionHasErrors(['betreff', 'beschreibung', 'kategorie_id', 'eingangskanal']);

        $this->assertDatabaseCount('beschwerden', 0);
    }

    public function test_fehlermeldungen_sind_deutsch(): void
    {
        $this->post(route('beschwerden.store'), $this->gueltigeDaten(['betreff' => '']))
            ->assertSessionHasErrors(['betreff' => 'Bitte füllen Sie das Feld „Betreff“ aus.']);
    }

    public function test_rueckmeldung_braucht_email(): void
    {
        $this->post(route('beschwerden.store'), $this->gueltigeDaten(['rueckmeldung_erwuenscht' => '1']))
            ->assertSessionHasErrors(['buerger_email' => 'Für eine Rückmeldung brauchen wir eine E-Mail-Adresse.']);
    }

    public function test_alte_eingaben_bleiben_nach_fehler_erhalten(): void
    {
        $this->from(route('beschwerden.create'))
            ->post(route('beschwerden.store'), ['betreff' => 'Mein Betreff'])
            ->assertSessionHasInput('betreff', 'Mein Betreff');
    }

    public function test_bearbeiten_aendert_betreff(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        $this->put(route('beschwerden.update', $beschwerde), $this->gueltigeDaten(['betreff' => 'Neuer Betreff']))
            ->assertRedirect(route('beschwerden.show', $beschwerde));

        $this->assertSame('Neuer Betreff', $beschwerde->fresh()->betreff);
    }

    public function test_detailseite_zeigt_statusverlauf(): void
    {
        $beschwerde = Beschwerde::factory()->create();
        $beschwerde->statuswechsel()->create(['nach_status' => 'eingegangen', 'bemerkung' => 'Beschwerde erfasst']);

        $this->get(route('beschwerden.show', $beschwerde))
            ->assertOk()
            ->assertSee($beschwerde->aktenzeichen)
            ->assertSee('Statusverlauf')
            ->assertSee('Beschwerde erfasst');
    }

    public function test_statuswechsel_ueber_die_maske(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        $this->post(route('beschwerden.status', $beschwerde), ['status' => 'in_pruefung'])
            ->assertRedirect(route('beschwerden.show', $beschwerde));

        $this->assertSame('in_pruefung', $beschwerde->fresh()->status->value);
    }

    public function test_ablehnung_ohne_begruendung_wird_abgewiesen(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        $this->post(route('beschwerden.status', $beschwerde), ['status' => 'abgelehnt'])
            ->assertSessionHasErrors(['bemerkung' => 'Bitte begründen Sie die Ablehnung.']);
    }

    public function test_unerlaubter_statuswechsel_meldet_fehler(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        $this->post(route('beschwerden.status', $beschwerde), ['status' => 'erledigt'])
            ->assertSessionHasErrors('status');
    }

    public function test_csrf_schutz_ist_aktiv(): void
    {
        // In Tests ist CSRF normalerweise abgeschaltet; hier bewusst wieder einschalten
        $this->withMiddleware(ValidateCsrfToken::class);
        $this->app['env'] = 'production';

        $this->post(route('beschwerden.store'), $this->gueltigeDaten())->assertStatus(419);
    }
}
