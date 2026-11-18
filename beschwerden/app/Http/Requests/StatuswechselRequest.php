<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\BeschwerdeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// → Handbuch 12.4 „Auswahllisten und Master-Detail“
class StatuswechselRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // ab Tag 4 über die Policy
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
