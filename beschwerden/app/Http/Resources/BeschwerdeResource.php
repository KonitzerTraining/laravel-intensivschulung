<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Beschwerde;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// API-Resource: legt fest, wie eine Beschwerde als JSON aussieht.
// Datenbankspalten und API sind entkoppelt – interne Felder bleiben verborgen.
// → Handbuch 17.3 „API-Resources“
/** @mixin Beschwerde */
class BeschwerdeResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'aktenzeichen' => $this->aktenzeichen,
            'betreff' => $this->betreff,
            'beschreibung' => $this->beschreibung,
            'ort' => $this->ort,
            'status' => [
                'wert' => $this->status->value,
                'text' => $this->status->label(),
            ],
            'prioritaet' => $this->prioritaet->value,
            'eingangskanal' => $this->eingangskanal->value,
            // whenLoaded: nur ausgeben, wenn die Relation geladen wurde (kein verstecktes N+1)
            'kategorie' => $this->whenLoaded('kategorie', fn () => [
                'id' => $this->kategorie->id,
                'name' => $this->kategorie->name,
            ]),
            'fachbereich' => $this->whenLoaded('fachbereich', fn () => [
                'id' => $this->fachbereich->id,
                'kuerzel' => $this->fachbereich->kuerzel,
                'name' => $this->fachbereich->name,
            ]),
            'eingegangen_am' => $this->eingegangen_am->toIso8601String(),
            'frist_bis' => $this->frist_bis->toDateString(),
            'ueberfaellig' => $this->ist_ueberfaellig,
            'abgeschlossen_am' => $this->abgeschlossen_am?->toIso8601String(),
            'statusverlauf' => StatuswechselResource::collection($this->whenLoaded('statuswechsel')),
            // Personenbezogene Daten nur für Berechtigte (Datensparsamkeit, DSGVO)
            'person' => $this->when($request->user()?->can('update', $this->resource), fn () => [
                'name' => $this->buerger_name,
                'email' => $this->buerger_email,
            ]),
            'links' => [
                'self' => route('api.beschwerden.show', $this->resource),
            ],
        ];
    }
}
