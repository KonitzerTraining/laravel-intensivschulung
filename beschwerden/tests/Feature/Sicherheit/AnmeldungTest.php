<?php

declare(strict_types=1);

namespace Tests\Feature\Sicherheit;

use App\Enums\Rolle;
use App\Models\Fachbereich;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use LdapRecord\Laravel\Testing\DirectoryEmulator;
use LdapRecord\Models\OpenLDAP\User as LdapUser;
use Tests\TestCase;

// → Handbuch 16.2 „Anmeldung gegen LDAP“
class AnmeldungTest extends TestCase
{
    use RefreshDatabase;

    public function test_anmeldung_mit_lokalem_konto(): void
    {
        $user = User::factory()->create(['benutzername' => 's.berger']);

        $this->post(route('anmelden'), ['benutzername' => 's.berger', 'password' => 'schulung'])
            ->assertRedirect(route('start'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_falsches_kennwort(): void
    {
        User::factory()->create(['benutzername' => 's.berger']);

        $this->post(route('anmelden'), ['benutzername' => 's.berger', 'password' => 'falsch'])
            ->assertSessionHasErrors(['benutzername' => 'Benutzername oder Kennwort sind falsch.']);

        $this->assertGuest();
    }

    public function test_nach_fuenf_fehlversuchen_wird_gebremst(): void
    {
        User::factory()->create(['benutzername' => 's.berger']);

        foreach (range(1, 5) as $versuch) {
            $this->post(route('anmelden'), ['benutzername' => 's.berger', 'password' => 'falsch']);
        }

        $this->post(route('anmelden'), ['benutzername' => 's.berger', 'password' => 'schulung'])
            ->assertSessionHasErrors('benutzername');
        $this->assertGuest();
    }

    public function test_abmelden(): void
    {
        $this->alsLeitung();

        $this->post(route('abmelden'))->assertRedirect(route('anmelden'));
        $this->assertGuest();
    }

    public function test_ldap_anmeldung_uebernimmt_rolle_und_fachbereich(): void
    {
        // Verzeichnis im Speicher statt echtem OpenLDAP
        config(['auth.guards.web.provider' => 'ldap']);
        $fake = DirectoryEmulator::setup('default');
        $fachbereich = Fachbereich::factory()->create(['kuerzel' => '66']);

        $ldapUser = LdapUser::create([
            'cn' => 'Sandra Berger', 'sn' => 'Berger', 'uid' => 's.berger',
            'mail' => 's.berger@musterstadt.test', 'title' => 'Sachbearbeitung', 'departmentNumber' => '66',
            'entryuuid' => (string) Str::uuid(),   // OpenLDAP: eindeutige ID für den Abgleich
        ]);
        $fake->actingAs($ldapUser);   // die nächste Bind-Anfrage für diesen Benutzer gelingt

        $this->post(route('anmelden'), ['benutzername' => 's.berger', 'password' => 'egal'])
            ->assertRedirect(route('start'));

        $user = User::where('email', 's.berger@musterstadt.test')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(Rolle::Sachbearbeitung, $user->rolle);
        $this->assertSame($fachbereich->id, $user->fachbereich_id);
    }
}
