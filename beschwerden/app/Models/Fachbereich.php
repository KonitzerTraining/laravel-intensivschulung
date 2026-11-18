<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\FachbereichFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Organisationseinheit der Verwaltung (Tiefbau, Ordnungsamt …)
// → Handbuch 6.2 „Modelle“
/**
 * @property int $id
 * @property string $kuerzel
 * @property string $name
 * @property bool $aktiv
 * @property-read int $offen         aus withCount()
 * @property-read int $ueberfaellig  aus withCount()
 */
#[Table('fachbereiche')] // deutscher Plural – Laravel würde sonst „fachbereichs“ raten
#[Fillable(['kuerzel', 'name', 'email', 'aktiv'])]
class Fachbereich extends Model
{
    /** @use HasFactory<FachbereichFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['aktiv' => 'boolean'];
    }

    // 1:n – ein Fachbereich hat viele Kategorien
    // → Handbuch 6.3 „Relationen“
    /** @return HasMany<Kategorie, $this> */
    public function kategorien(): HasMany
    {
        return $this->hasMany(Kategorie::class);
    }

    /** @return HasMany<Beschwerde, $this> */
    public function beschwerden(): HasMany
    {
        return $this->hasMany(Beschwerde::class);
    }

    // Lokaler Scope: Fachbereich::aktiv()->get()
    // → Handbuch 6.5 „Query Builder und Scopes“
    /** @param  Builder<Fachbereich>  $query */
    #[Scope]
    protected function aktiv(Builder $query): void
    {
        $query->where('aktiv', true);
    }
}
