<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Beschwerde;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// HTTP-Tests: rufen eine Seite auf und prüfen die Antwort
// → Handbuch 8.2 „Laravel-Testaufbau“
class StartseiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->alsLeitung();   // seit Tag 4 sind alle Seiten nur nach Anmeldung erreichbar
    }

    public function test_startseite_zeigt_kennzahlen(): void
    {
        Beschwerde::factory()->count(3)->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Beschwerdemanagement')
            ->assertSeeInOrder(['Eingegangen', 'In Prüfung', 'In Bearbeitung', 'Erledigt', 'Abgelehnt']);
    }

    public function test_ablauf_zeigt_vier_schritte(): void
    {
        $this->get(route('ablauf'))
            ->assertOk()
            ->assertSeeInOrder(['Eingang', 'Prüfung', 'Bearbeitung', 'Abschluss']);
    }

    public function test_liste_laedt_ohne_n_plus_1_abfragen(): void
    {
        // Gleich viele Abfragen bei 2 und bei 12 Beschwerden – sonst wäre es ein N+1-Problem
        Beschwerde::factory()->count(2)->create();
        $wenige = $this->zaehleAbfragen(fn () => $this->get(route('beschwerden.index'))->assertOk());

        Beschwerde::factory()->count(10)->create();
        $viele = $this->zaehleAbfragen(fn () => $this->get(route('beschwerden.index'))->assertOk());

        $this->assertSame($wenige, $viele);
    }

    private function zaehleAbfragen(callable $aktion): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $aktion();
        DB::disableQueryLog();

        return count(DB::getQueryLog());
    }
}
