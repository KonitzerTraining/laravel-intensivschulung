<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

// Erster HTTP-Test: ruft eine Seite auf und prüft die Antwort
// → Handbuch 8.2 „Laravel-Testaufbau“
class StartseiteTest extends TestCase
{
    public function test_startseite_ist_erreichbar(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Beschwerdemanagement');
    }

    public function test_ablauf_zeigt_vier_schritte(): void
    {
        $this->get(route('ablauf'))
            ->assertOk()
            ->assertSeeInOrder(['Eingang', 'Prüfung', 'Bearbeitung', 'Abschluss']);
    }
}
