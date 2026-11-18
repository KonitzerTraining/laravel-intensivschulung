<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\BeschwerdeStatus;
use App\Exceptions\UngueltigerStatuswechsel;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

// Reiner Unit-Test: kein Laravel, keine Datenbank – läuft in Millisekunden
// → Handbuch 8.3 „Assertions und Data Provider“
class BeschwerdeStatusTest extends TestCase
{
    /** @return array<string, array{BeschwerdeStatus, BeschwerdeStatus, bool}> */
    public static function wechsel(): array
    {
        // Jeder Eintrag wird ein eigener Testfall mit sprechendem Namen
        return [
            'Eingang → Prüfung' => [BeschwerdeStatus::Eingegangen, BeschwerdeStatus::InPruefung, true],
            'Eingang → Ablehnung' => [BeschwerdeStatus::Eingegangen, BeschwerdeStatus::Abgelehnt, true],
            'Eingang → Erledigt' => [BeschwerdeStatus::Eingegangen, BeschwerdeStatus::Erledigt, false],
            'Prüfung → Bearbeitung' => [BeschwerdeStatus::InPruefung, BeschwerdeStatus::InBearbeitung, true],
            'Bearbeitung → Erledigt' => [BeschwerdeStatus::InBearbeitung, BeschwerdeStatus::Erledigt, true],
            'Bearbeitung → zurück in Prüfung' => [BeschwerdeStatus::InBearbeitung, BeschwerdeStatus::InPruefung, true],
            'Erledigt → Bearbeitung' => [BeschwerdeStatus::Erledigt, BeschwerdeStatus::InBearbeitung, false],
            'Abgelehnt → Prüfung' => [BeschwerdeStatus::Abgelehnt, BeschwerdeStatus::InPruefung, false],
        ];
    }

    #[DataProvider('wechsel')]
    public function test_erlaubte_und_verbotene_wechsel(BeschwerdeStatus $von, BeschwerdeStatus $nach, bool $erlaubt): void
    {
        $this->assertSame($erlaubt, $von->kannWechselnZu($nach));
    }

    public function test_abgeschlossene_status_haben_keine_folgestatus(): void
    {
        $this->assertTrue(BeschwerdeStatus::Erledigt->istAbgeschlossen());
        $this->assertSame([], BeschwerdeStatus::Abgelehnt->folgestatus());
    }

    public function test_verbotener_wechsel_wirft_exception(): void
    {
        $this->expectException(UngueltigerStatuswechsel::class);
        $this->expectExceptionMessage('„Erledigt“ auf „In Prüfung“');

        BeschwerdeStatus::Erledigt->pruefeWechselZu(BeschwerdeStatus::InPruefung);
    }

    public function test_optionen_fuer_auswahllisten(): void
    {
        $this->assertSame('In Bearbeitung', BeschwerdeStatus::optionen()['in_bearbeitung']);
        $this->assertCount(5, BeschwerdeStatus::optionen());
    }
}
