<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BeschwerdeStatus;
use App\Enums\Eingangskanal;
use App\Enums\Prioritaet;
use App\Models\Concerns\HatAktenzeichen;
use Carbon\CarbonInterface;
use Database\Factories\BeschwerdeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// Zentrales Modell: eine Beschwerde einer Bürgerin oder eines Bürgers
// Active Record: das Objekt kennt seine Tabelle und speichert sich selbst ($beschwerde->save())
// → Handbuch 6.1 „Active Record im Vergleich“ und 6.2 „Modelle“
/**
 * PHPDoc-Eigenschaften: helfen PhpStorm und Larastan, die Typen nach dem Cast zu kennen
 * → Handbuch 19.2 „Statische Analyse“
 *
 * @property int $id
 * @property string $aktenzeichen
 * @property string $betreff
 * @property string $beschreibung
 * @property string|null $ort
 * @property BeschwerdeStatus $status
 * @property Eingangskanal $eingangskanal
 * @property Prioritaet $prioritaet
 * @property int $kategorie_id
 * @property int $fachbereich_id
 * @property int|null $bearbeitung_id
 * @property string|null $buerger_name
 * @property string|null $buerger_email
 * @property string|null $buerger_telefon
 * @property bool $rueckmeldung_erwuenscht
 * @property CarbonInterface $eingegangen_am
 * @property CarbonInterface $frist_bis
 * @property CarbonInterface|null $abgeschlossen_am
 * @property array<string, mixed>|null $zusatzdaten
 * @property-read bool $ist_ueberfaellig
 * @property-read Kategorie $kategorie
 * @property-read Fachbereich $fachbereich
 */
#[Table('beschwerden')]
#[Fillable([
    'betreff', 'beschreibung', 'ort', 'eingangskanal', 'prioritaet',
    'kategorie_id', 'fachbereich_id',
    'buerger_name', 'buerger_email', 'buerger_telefon', 'rueckmeldung_erwuenscht',
    'eingegangen_am', 'zusatzdaten',
])]
class Beschwerde extends Model
{
    /** @use HasFactory<BeschwerdeFactory> */
    use HasFactory;

    use HatAktenzeichen;     // Aktenzeichen aus der Sequenz – als Trait ausgelagert (Tag 3)
    use SoftDeletes;

    // Casts wandeln Datenbankwerte in PHP-Typen um – und beim Speichern zurück
    // → Handbuch 6.4 „Casts mit Enums“
    protected function casts(): array
    {
        return [
            'status' => BeschwerdeStatus::class,
            'eingangskanal' => Eingangskanal::class,
            'prioritaet' => Prioritaet::class,
            'rueckmeldung_erwuenscht' => 'boolean',
            'eingegangen_am' => 'immutable_datetime',
            'frist_bis' => 'immutable_date',
            'abgeschlossen_am' => 'immutable_datetime',
            'zusatzdaten' => 'array',          // jsonb ↔ PHP-Array
        ];
    }

    // Model-Events: läuft vor dem ersten INSERT
    // → Handbuch 6.6 „Model-Events und Aktenzeichen“
    protected static function booted(): void
    {
        static::creating(function (Beschwerde $beschwerde): void {
            $beschwerde->eingegangen_am ??= now();
            $beschwerde->status ??= BeschwerdeStatus::Eingegangen;

            // Fachbereich und Frist ergeben sich aus der Kategorie, wenn nicht gesetzt.
            // ?? prüft wie isset(): auch $kategorie->frist_tage bei $kategorie === null ist erlaubt
            $kategorie = Kategorie::find($beschwerde->kategorie_id);
            $beschwerde->fachbereich_id ??= $kategorie?->fachbereich_id;
            $beschwerde->frist_bis ??= $beschwerde->eingegangen_am
                ->addDays($kategorie->frist_tage ?? config('beschwerden.standardfrist_tage'));
        });
    }

    // ---------------------------------------------------------------- Relationen
    // → Handbuch 6.3 „Relationen“

    /** @return BelongsTo<Kategorie, $this> */
    public function kategorie(): BelongsTo
    {
        return $this->belongsTo(Kategorie::class);
    }

    /** @return BelongsTo<Fachbereich, $this> */
    public function fachbereich(): BelongsTo
    {
        return $this->belongsTo(Fachbereich::class);
    }

    /** @return BelongsTo<User, $this> */
    public function bearbeitung(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bearbeitung_id');
    }

    /** @return HasMany<Statuswechsel, $this> */
    public function statuswechsel(): HasMany
    {
        return $this->hasMany(Statuswechsel::class)->orderBy('created_at')->orderBy('id');
    }

    // ---------------------------------------------------------------- Scopes
    // → Handbuch 6.5 „Query Builder und Scopes“

    /** @param  Builder<Beschwerde>  $query */
    #[Scope]
    protected function offen(Builder $query): void
    {
        $query->whereNotIn('status', [BeschwerdeStatus::Erledigt, BeschwerdeStatus::Abgelehnt]);
    }

    /** @param  Builder<Beschwerde>  $query */
    #[Scope]
    protected function ueberfaellig(Builder $query): void
    {
        $query->offen()->whereDate('frist_bis', '<', today());
    }

    /**
     * Filter aus der Tabellenansicht – Werte kommen aus der URL (?q=…&status=…)
     * → Handbuch 13.3 „Filter und Suche“
     *
     * @param  Builder<Beschwerde>  $query
     * @param  array<string, mixed>  $filter
     */
    #[Scope]
    protected function gefiltert(Builder $query, array $filter): void
    {
        // when(): Bedingung nur anwenden, wenn der Wert gesetzt ist
        $query
            ->when($filter['q'] ?? null, fn (Builder $q, string $suche) => $q->whereAny(
                ['aktenzeichen', 'betreff', 'beschreibung', 'ort'],
                'ilike',                                  // ILIKE: PostgreSQL, ohne Groß-/Kleinschreibung
                '%'.addcslashes($suche, '%_\\').'%',     // % und _ aus der Eingabe entschärfen
            ))
            ->when($filter['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filter['fachbereich_id'] ?? null, fn (Builder $q, $id) => $q->where('fachbereich_id', $id))
            ->when($filter['kategorie_id'] ?? null, fn (Builder $q, $id) => $q->where('kategorie_id', $id))
            ->when($filter['ueberfaellig'] ?? false, fn (Builder $q) => $q->ueberfaellig());
    }

    // ---------------------------------------------------------------- berechnete Attribute
    // Aufruf als Eigenschaft: $beschwerde->ist_ueberfaellig
    // → Handbuch 6.4 „Casts mit Enums“

    /** @return Attribute<bool, never> */
    protected function istUeberfaellig(): Attribute
    {
        return Attribute::get(
            fn (): bool => ! $this->status->istAbgeschlossen() && $this->frist_bis->isPast() && ! $this->frist_bis->isToday()
        );
    }
}
