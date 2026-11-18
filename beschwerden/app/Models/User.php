<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Rolle;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use LdapRecord\Laravel\Auth\AuthenticatesWithLdap;
use LdapRecord\Laravel\Auth\LdapAuthenticatable;

// Benutzerkonto der Verwaltung – lokal oder aus dem LDAP synchronisiert
// → Handbuch 16.2 „Anmeldung gegen LDAP“
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $benutzername
 * @property Rolle $rolle
 * @property int|null $fachbereich_id
 */
#[Fillable(['name', 'email', 'password', 'benutzername', 'rolle', 'fachbereich_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements LdapAuthenticatable
{
    use AuthenticatesWithLdap;

    // guid/domain für den Abgleich mit dem Verzeichnis
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;            // API-Tokens mit Sanctum (Tag 5)

    use Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',   // wird beim Zuweisen automatisch mit bcrypt gehasht
            'rolle' => Rolle::class,
        ];
    }

    /** @return BelongsTo<Fachbereich, $this> */
    public function fachbereich(): BelongsTo
    {
        return $this->belongsTo(Fachbereich::class);
    }

    public function istLeitung(): bool
    {
        return in_array($this->rolle, [Rolle::Leitung, Rolle::Admin], true);
    }
}
