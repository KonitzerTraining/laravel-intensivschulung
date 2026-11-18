<?php

declare(strict_types=1);

namespace App\Ldap;

use App\Enums\Rolle;
use App\Models\Fachbereich;
use App\Models\User;
use LdapRecord\Models\Model as LdapModel;

// Attribut-Handler: wird bei jeder LDAP-Anmeldung aufgerufen und überträgt
// Rolle (title) und Fachbereich (departmentNumber) aus dem Verzeichnis in die Datenbank.
// → Handbuch 16.2 „Anmeldung gegen LDAP“
class RolleAusVerzeichnis
{
    public function handle(LdapModel $ldap, User $user): void
    {
        $user->benutzername = $ldap->getFirstAttribute('uid');

        $user->rolle = $ldap->getFirstAttribute('title') === 'Leitung'
            ? Rolle::Leitung
            : Rolle::Sachbearbeitung;

        $kuerzel = $ldap->getFirstAttribute('departmentNumber');
        $user->fachbereich_id = $kuerzel ? Fachbereich::where('kuerzel', $kuerzel)->value('id') : null;
    }
}
