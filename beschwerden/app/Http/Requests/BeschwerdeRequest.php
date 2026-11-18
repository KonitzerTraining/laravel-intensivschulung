<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Eingangskanal;
use App\Enums\Prioritaet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Form Request: Validierung und Berechtigung an einer Stelle, außerhalb des Controllers.
// Schlägt die Validierung fehl, leitet Laravel automatisch zurück – mit Fehlern und alten Eingaben.
// → Handbuch 12.2 „Form Requests und Validierungsregeln“
class BeschwerdeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // ab Tag 4 über die Policy (BeschwerdePolicy)
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'betreff' => ['required', 'string', 'max:200'],
            'beschreibung' => ['required', 'string', 'min:10', 'max:5000'],
            'ort' => ['nullable', 'string', 'max:200'],
            'kategorie_id' => ['required', 'integer', Rule::exists('kategorien', 'id')],
            'eingangskanal' => ['required', Rule::enum(Eingangskanal::class)],
            'prioritaet' => ['required', Rule::enum(Prioritaet::class)],
            'buerger_name' => ['nullable', 'string', 'max:150'],
            'buerger_email' => ['nullable', 'email', 'max:255', 'required_if_accepted:rueckmeldung_erwuenscht'],
            'buerger_telefon' => ['nullable', 'string', 'max:50'],
            'rueckmeldung_erwuenscht' => ['boolean'],
        ];
    }

    /** @return array<string, string> eigene Meldungen für einzelne Regeln */
    public function messages(): array
    {
        return [
            'buerger_email.required_if_accepted' => 'Für eine Rückmeldung brauchen wir eine E-Mail-Adresse.',
        ];
    }

    // Vor der Validierung: nicht angehakte Checkbox wird als false mitgeschickt
    protected function prepareForValidation(): void
    {
        $this->merge(['rueckmeldung_erwuenscht' => $this->boolean('rueckmeldung_erwuenscht')]);
    }
}
