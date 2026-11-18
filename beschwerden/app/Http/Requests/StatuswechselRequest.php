<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\BeschwerdeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// → Handbuch 12.4 „Auswahllisten und Master-Detail“
class StatuswechselRequest extends FormRequest
{
    // → Handbuch 16.3 „Rollen, Policies und Gates“
    public function authorize(): bool
    {
        $ziel = BeschwerdeStatus::tryFrom((string) $this->input('status'));

        // Unbekannter Status: durchlassen, die Validierung meldet den Fehler verständlich
        return $ziel === null || $this->user()->can('statusWechseln', [$this->route('beschwerde'), $ziel]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(BeschwerdeStatus::class)],
            // Ablehnungen müssen begründet werden
            'bemerkung' => ['nullable', 'string', 'max:1000', 'required_if:status,abgelehnt'],
        ];
    }

    public function messages(): array
    {
        return ['bemerkung.required_if' => 'Bitte begründen Sie die Ablehnung.'];
    }

    public function neuerStatus(): BeschwerdeStatus
    {
        return $this->enum('status', BeschwerdeStatus::class);
    }
}
