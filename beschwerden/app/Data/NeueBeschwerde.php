<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\Eingangskanal;
use App\Enums\Prioritaet;

// DTO (Data Transfer Object): unveränderliches Datenpaket zwischen Controller und Service.
// readonly class + Constructor Property Promotion = Java-Record / C#-record / Python-dataclass(frozen)
// → Handbuch 9.3 „DTOs mit readonly-Klassen“
final readonly class NeueBeschwerde
{
    public function __construct(
        public string $betreff,
        public string $beschreibung,
        public int $kategorieId,
        public Eingangskanal $eingangskanal,
        public Prioritaet $prioritaet = Prioritaet::Normal,
        public ?string $ort = null,
        public ?string $buergerName = null,
        public ?string $buergerEmail = null,
        public ?string $buergerTelefon = null,
        public bool $rueckmeldungErwuenscht = false,
    ) {}

    /**
     * Aus validierten Formulardaten (snake_case) wird das DTO (camelCase).
     *
     * @param  array<string, mixed>  $daten
     */
    public static function ausArray(array $daten): self
    {
        return new self(
            betreff: $daten['betreff'],
            beschreibung: $daten['beschreibung'],
            kategorieId: (int) $daten['kategorie_id'],
            eingangskanal: Eingangskanal::from($daten['eingangskanal']),
            prioritaet: Prioritaet::tryFrom($daten['prioritaet'] ?? '') ?? Prioritaet::Normal,
            ort: $daten['ort'] ?? null,
            buergerName: $daten['buerger_name'] ?? null,
            buergerEmail: $daten['buerger_email'] ?? null,
            buergerTelefon: $daten['buerger_telefon'] ?? null,
            rueckmeldungErwuenscht: (bool) ($daten['rueckmeldung_erwuenscht'] ?? false),
        );
    }

    /** @return array<string, mixed> Spalten für Beschwerde::create() */
    public function alsSpalten(): array
    {
        return [
            'betreff' => $this->betreff,
            'beschreibung' => $this->beschreibung,
            'kategorie_id' => $this->kategorieId,
            'eingangskanal' => $this->eingangskanal,
            'prioritaet' => $this->prioritaet,
            'ort' => $this->ort,
            'buerger_name' => $this->buergerName,
            'buerger_email' => $this->buergerEmail,
            'buerger_telefon' => $this->buergerTelefon,
            'rueckmeldung_erwuenscht' => $this->rueckmeldungErwuenscht,
        ];
    }
}
