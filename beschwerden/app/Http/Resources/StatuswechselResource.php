<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Statuswechsel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// → Handbuch 17.3 „API-Resources“
/** @mixin Statuswechsel */
class StatuswechselResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'von' => $this->von_status?->value,
            'nach' => $this->nach_status->value,
            'bemerkung' => $this->bemerkung,
            'zeitpunkt' => $this->created_at->toIso8601String(),
        ];
    }
}
