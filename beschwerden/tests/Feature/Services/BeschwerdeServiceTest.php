<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Data\NeueBeschwerde;
use App\Enums\BeschwerdeStatus;
use App\Enums\Eingangskanal;
use App\Exceptions\UngueltigerStatuswechsel;
use App\Models\Beschwerde;
use App\Models\Kategorie;
use App\Services\BeschwerdeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// → Handbuch 9.2 „Service-Klassen und Dependency Injection“
class BeschwerdeServiceTest extends TestCase
{
    use RefreshDatabase;

    private BeschwerdeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        // Den Service aus dem Container holen – wie es auch der Controller bekommt
        $this->service = app(BeschwerdeService::class);
    }

    public function test_erfassen_legt_beschwerde_und_ersten_verlaufseintrag_an(): void
    {
        $kategorie = Kategorie::factory()->create();

        $beschwerde = $this->service->erfassen(new NeueBeschwerde(
            betreff: 'Laterne defekt',
            beschreibung: 'Seit Tagen dunkel im Parkweg.',
            kategorieId: $kategorie->id,
            eingangskanal: Eingangskanal::Telefon,
        ));

        $this->assertDatabaseHas('beschwerden', ['id' => $beschwerde->id, 'status' => 'eingegangen']);
        $this->assertCount(1, $beschwerde->statuswechsel);
        $this->assertSame(BeschwerdeStatus::Eingegangen, $beschwerde->statuswechsel->first()->nach_status);
    }

    public function test_statuswechsel_wird_protokolliert(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        $this->service->statusWechseln($beschwerde, BeschwerdeStatus::InPruefung, bemerkung: 'Zuständigkeit geklärt');

        $this->assertSame(BeschwerdeStatus::InPruefung, $beschwerde->fresh()->status);
        $this->assertDatabaseHas('statuswechsel', [
            'beschwerde_id' => $beschwerde->id,
            'von_status' => 'eingegangen',
            'nach_status' => 'in_pruefung',
            'bemerkung' => 'Zuständigkeit geklärt',
        ]);
    }

    public function test_abschluss_setzt_abgeschlossen_am(): void
    {
        $beschwerde = Beschwerde::factory()->mitStatus(BeschwerdeStatus::InBearbeitung)->create();

        $this->service->statusWechseln($beschwerde, BeschwerdeStatus::Erledigt);

        $this->assertNotNull($beschwerde->fresh()->abgeschlossen_am);
    }

    public function test_verbotener_wechsel_aendert_nichts(): void
    {
        $beschwerde = Beschwerde::factory()->create();

        try {
            $this->service->statusWechseln($beschwerde, BeschwerdeStatus::Erledigt);
            $this->fail('Exception erwartet');
        } catch (UngueltigerStatuswechsel) {
            $this->assertSame(BeschwerdeStatus::Eingegangen, $beschwerde->fresh()->status);
            $this->assertDatabaseCount('statuswechsel', 0);
        }
    }

    public function test_dto_aus_formulardaten(): void
    {
        $dto = NeueBeschwerde::ausArray([
            'betreff' => 'Test', 'beschreibung' => 'Beschreibung', 'kategorie_id' => '7',
            'eingangskanal' => 'email', 'rueckmeldung_erwuenscht' => '1',
        ]);

        $this->assertSame(7, $dto->kategorieId);
        $this->assertSame(Eingangskanal::Email, $dto->eingangskanal);
        $this->assertTrue($dto->rueckmeldungErwuenscht);
    }
}
