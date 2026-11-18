<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\BeschwerdeStatus;
use App\Models\Beschwerde;
use App\Models\User;

// Policy: alle Berechtigungen rund um Beschwerden an einer Stelle.
// Laravel findet sie über den Namen (Beschwerde → BeschwerdePolicy).
// Aufruf: $this->authorize('update', $beschwerde), @can('update', $beschwerde), ->can('update', 'beschwerde')
// → Handbuch 16.3 „Rollen, Policies und Gates“
class BeschwerdePolicy
{
    // Läuft vor allen anderen Prüfungen: Leitung und Administration dürfen alles
    public function before(User $user, string $faehigkeit): ?bool
    {
        return $user->istLeitung() ? true : null;   // null = weiter mit der eigentlichen Methode
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Beschwerde $beschwerde): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    // Sachbearbeitung darf nur Beschwerden des eigenen Fachbereichs bearbeiten
    public function update(User $user, Beschwerde $beschwerde): bool
    {
        return $user->fachbereich_id !== null && $user->fachbereich_id === $beschwerde->fachbereich_id;
    }

    // Ablehnen ist der Leitung vorbehalten (before() hat Leitung schon durchgelassen)
    public function statusWechseln(User $user, Beschwerde $beschwerde, BeschwerdeStatus $ziel): bool
    {
        return $this->update($user, $beschwerde) && $ziel !== BeschwerdeStatus::Abgelehnt;
    }

    public function delete(User $user, Beschwerde $beschwerde): bool
    {
        return false;
    }
}
