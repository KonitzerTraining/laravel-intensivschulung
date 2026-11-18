<?php

declare(strict_types=1);

namespace Tests\Feature\Sicherheit;

use App\Models\Beschwerde;
use App\Models\Kategorie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// → Handbuch 16.3 „Rollen, Policies und Gates“
class BerechtigungTest extends TestCase
{
    use RefreshDatabase;

    public function test_gaeste_werden_zur_anmeldung_geleitet(): void
    {
        $this->get(route('beschwerden.index'))->assertRedirect(route('anmelden'));
    }

    public function test_sachbearbeitung_bearbeitet_nur_den_eigenen_fachbereich(): void
    {
        $eigene = Beschwerde::factory()->create();
        $fremde = Beschwerde::factory()->create();
        $user = User::factory()->create(['fachbereich_id' => $eigene->fachbereich_id]);

        $this->assertTrue($user->can('update', $eigene));
        $this->assertFalse($user->can('update', $fremde));

        $this->actingAs($user)->get(route('beschwerden.edit', $fremde))->assertForbidden();
    }

    public function test_sachbearbeitung_darf_nicht_ablehnen(): void
    {
        $beschwerde = Beschwerde::factory()->create();
        $user = User::factory()->create(['fachbereich_id' => $beschwerde->fachbereich_id]);

        $this->actingAs($user)
            ->post(route('beschwerden.status', $beschwerde), ['status' => 'abgelehnt', 'bemerkung' => 'Kein Anlass'])
            ->assertForbidden();
    }

    public function test_leitung_darf_ablehnen(): void
    {
        $beschwerde = Beschwerde::factory()->create();
        $this->alsLeitung();

        $this->post(route('beschwerden.status', $beschwerde), ['status' => 'abgelehnt', 'bemerkung' => 'Kein Anlass'])
            ->assertRedirect();

        $this->assertSame('abgelehnt', $beschwerde->fresh()->status->value);
    }

    public function test_bearbeiten_schaltflaeche_nur_mit_berechtigung(): void
    {
        $beschwerde = Beschwerde::factory()->for(Kategorie::factory())->create();

        $this->actingAs(User::factory()->create())
            ->get(route('beschwerden.show', $beschwerde))
            ->assertOk()
            ->assertDontSee(route('beschwerden.edit', $beschwerde));
    }

    public function test_sicherheitsheader_werden_gesetzt(): void
    {
        $this->alsLeitung();

        $this->get(route('start'))
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_ausgabe_wird_maskiert(): void
    {
        $beschwerde = Beschwerde::factory()->create(['betreff' => '<script>alert(1)</script>']);
        $this->alsLeitung();

        $this->get(route('beschwerden.show', $beschwerde))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
