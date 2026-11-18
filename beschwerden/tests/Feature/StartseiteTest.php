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
        Beschwerde::factory()->count(20)->create();

        DB::enableQueryLog();
        $this->get(route('beschwerden.index'))->assertOk();

        // Beschwerden + Kategorien + Fachbereiche = 3 Abfragen, egal wie viele Zeilen
        $this->assertLessThanOrEqual(3, count(DB::getQueryLog()));
    }
}
