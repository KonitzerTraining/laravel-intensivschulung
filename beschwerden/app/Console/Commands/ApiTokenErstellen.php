<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// php artisan api:token s.berger --nur-lesen
// Der Token wird nur EINMAL angezeigt; in der Datenbank steht nur sein Hash.
// → Handbuch 17.4 „Token-Authentifizierung mit Sanctum“
#[Signature('api:token {benutzername} {--name=api} {--nur-lesen}')]
#[Description('Erstellt einen API-Token (Sanctum) für ein Benutzerkonto')]
class ApiTokenErstellen extends Command
{
    public function handle(): int
    {
        $user = User::where('benutzername', $this->argument('benutzername'))->first();
        if (! $user) {
            $this->error('Benutzerkonto nicht gefunden.');

            return self::FAILURE;
        }

        $faehigkeiten = $this->option('nur-lesen')
            ? ['beschwerden:lesen']
            : ['beschwerden:lesen', 'beschwerden:schreiben'];

        $token = $user->createToken($this->option('name'), $faehigkeiten, now()->addDays(30));

        $this->info('Token (30 Tage gültig, nur jetzt sichtbar):');
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
