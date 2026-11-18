<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Beschwerde;
use App\Models\Kategorie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

// Feature-Tests für die REST-API
// → Handbuch 18.3 „HTTP-Tests für die API“
class BeschwerdeApiTest extends TestCase
{
    use RefreshDatabase;

    private function mitToken(array $faehigkeiten = ['beschwerden:lesen', 'beschwerden:schreiben'], ?User $user = null): User
    {
        $user ??= User::factory()->leitung()->create();
        // Sanctum::actingAs simuliert einen gültigen Token mit diesen Fähigkeiten
        Sanctum::actingAs($user, $faehigkeiten);

        return $user;
    }

    public function test_ohne_token_401(): void
    {
        $this->getJson('/api/v1/beschwerden')->assertUnauthorized();
    }

    public function test_liste_liefert_seiten_und_metadaten(): void
    {
        $this->mitToken(['beschwerden:lesen']);
        Beschwerde::factory()->count(3)->create();

        $this->getJson('/api/v1/beschwerden?pro_seite=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 3)
            ->assertJsonStructure(['data' => [['aktenzeichen', 'status' => ['wert', 'text'], 'kategorie', 'links']], 'links', 'meta']);
    }

    public function test_einzelne_beschwerde_mit_statusverlauf(): void
    {
        $this->mitToken(['beschwerden:lesen']);
        $beschwerde = Beschwerde::factory()->create();
        $beschwerde->statuswechsel()->create(['nach_status' => 'eingegangen']);

        // AssertableJson: JSON Schritt für Schritt prüfen
        $this->getJson("/api/v1/beschwerden/{$beschwerde->id}")
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->where('data.aktenzeichen', $beschwerde->aktenzeichen)
                ->where('data.status.wert', 'eingegangen')
                ->has('data.statusverlauf', 1)
                ->etc());
    }

    public function test_anlegen_liefert_201_und_location(): void
    {
        $this->mitToken();
        $kategorie = Kategorie::factory()->create();

        $antwort = $this->postJson('/api/v1/beschwerden', [
            'betreff' => 'Laterne defekt',
            'beschreibung' => 'Seit Tagen dunkel im Parkweg.',
            'kategorie_id' => $kategorie->id,
            'eingangskanal' => 'online',
            'prioritaet' => 'normal',
        ]);

        $antwort->assertCreated()->assertHeader('Location');
        $this->assertDatabaseHas('beschwerden', ['betreff' => 'Laterne defekt']);
    }

    public function test_validierungsfehler_als_json_422(): void
    {
        $this->mitToken();

        $this->postJson('/api/v1/beschwerden', ['betreff' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['betreff', 'beschreibung', 'kategorie_id']);
    }

    public function test_token_nur_lesen_darf_nicht_schreiben(): void
    {
        $this->mitToken(['beschwerden:lesen']);

        $this->postJson('/api/v1/beschwerden', [])->assertForbidden();
    }

    public function test_statuswechsel_ueber_die_api(): void
    {
        $this->mitToken();
        $beschwerde = Beschwerde::factory()->create();

        $this->patchJson("/api/v1/beschwerden/{$beschwerde->id}/status", ['status' => 'in_pruefung'])
            ->assertOk()
            ->assertJsonPath('data.status.wert', 'in_pruefung');
    }

    public function test_unerlaubter_statuswechsel_422(): void
    {
        $this->mitToken();
        $beschwerde = Beschwerde::factory()->create();

        $this->patchJson("/api/v1/beschwerden/{$beschwerde->id}/status", ['status' => 'erledigt'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
    }

    public function test_personendaten_nur_fuer_berechtigte(): void
    {
        $beschwerde = Beschwerde::factory()->create(['buerger_name' => 'Petra Lange']);
        $this->mitToken(['beschwerden:lesen'], User::factory()->create());   // fremder Fachbereich

        $this->getJson("/api/v1/beschwerden/{$beschwerde->id}")
            ->assertOk()
            ->assertJsonMissingPath('data.person');
    }

    public function test_unbekannte_id_404_als_json(): void
    {
        $this->mitToken(['beschwerden:lesen']);

        $this->getJson('/api/v1/beschwerden/999999')->assertNotFound()->assertJsonStructure(['message']);
    }
}
