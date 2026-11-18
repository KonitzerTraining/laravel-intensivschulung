<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// → Handbuch 17.4 „Token-Authentifizierung mit Sanctum“
class ApiTokenBefehlTest extends TestCase
{
    use RefreshDatabase;

    public function test_befehl_erstellt_token_mit_faehigkeiten(): void
    {
        $user = User::factory()->create(['benutzername' => 's.berger']);

        $this->artisan('api:token', ['benutzername' => 's.berger', '--nur-lesen' => true])
            ->expectsOutputToContain('nur jetzt sichtbar')
            ->assertSuccessful();

        $this->assertSame(['beschwerden:lesen'], $user->tokens()->sole()->abilities);
    }

    public function test_echter_token_im_header(): void
    {
        $user = User::factory()->leitung()->create();
        $token = $user->createToken('test', ['beschwerden:lesen'])->plainTextToken;

        $this->withToken($token)->getJson('/api/v1/beschwerden')->assertOk();
    }
}
