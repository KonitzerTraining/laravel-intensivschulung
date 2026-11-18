<?php

namespace Database\Seeders;

use App\Enums\Rolle;
use App\Models\Fachbereich;
use App\Models\User;
use Illuminate\Database\Seeder;

// Lokale Konten für AUTH_PROVIDER=users – dieselben Personen wie im Test-LDAP.
// Kennwort jeweils „schulung“ (Platzhalter nur für die Schulungsumgebung).
// → Handbuch 16.3 „Rollen, Policies und Gates“
class BenutzerSeeder extends Seeder
{
    public function run(): void
    {
        $konten = [
            ['s.berger', 'Sandra Berger', Rolle::Sachbearbeitung, '66'],
            ['m.yilmaz', 'Murat Yilmaz', Rolle::Sachbearbeitung, '32'],
            ['k.hoffmann', 'Katrin Hoffmann', Rolle::Leitung, null],
        ];

        foreach ($konten as [$benutzername, $name, $rolle, $kuerzel]) {
            User::updateOrCreate(
                ['benutzername' => $benutzername],
                [
                    'name' => $name,
                    'email' => $benutzername.'@musterstadt.test',
                    'password' => 'schulung',            // Cast „hashed“ hasht automatisch
                    'rolle' => $rolle,
                    'fachbereich_id' => $kuerzel ? Fachbereich::where('kuerzel', $kuerzel)->value('id') : null,
                ],
            );
        }
    }
}
