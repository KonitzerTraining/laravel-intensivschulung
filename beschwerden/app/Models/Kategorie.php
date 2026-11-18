<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\KategorieFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Art der Beschwerde mit zuständigem Fachbereich und Bearbeitungsfrist
// → Handbuch 6.2 „Modelle“
/**
 * @property int $id
 * @property string $name
 * @property int $fachbereich_id
 * @property int $frist_tage
 * @property-read Fachbereich $fachbereich
 */
#[Table('kategorien')]
#[Fillable(['name', 'fachbereich_id', 'frist_tage'])]
class Kategorie extends Model
{
    /** @use HasFactory<KategorieFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['frist_tage' => 'integer'];
    }

    // n:1 – Gegenstück zu Fachbereich::kategorien()
    // → Handbuch 6.3 „Relationen“
    /** @return BelongsTo<Fachbereich, $this> */
    public function fachbereich(): BelongsTo
    {
        return $this->belongsTo(Fachbereich::class);
    }

    /** @return HasMany<Beschwerde, $this> */
    public function beschwerden(): HasMany
    {
        return $this->hasMany(Beschwerde::class);
    }
}
