<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BeschwerdeStatus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Ein Eintrag im Statusverlauf – wird nur angelegt, nie geändert
// → Handbuch 6.3 „Relationen“
/**
 * @property BeschwerdeStatus|null $von_status
 * @property BeschwerdeStatus $nach_status
 * @property string|null $bemerkung
 * @property CarbonImmutable $created_at
 * @property-read User|null $user
 */
#[Table('statuswechsel')]
#[Fillable(['beschwerde_id', 'von_status', 'nach_status', 'user_id', 'bemerkung'])]
class Statuswechsel extends Model
{
    // Es gibt nur created_at, kein updated_at
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'von_status' => BeschwerdeStatus::class,
            'nach_status' => BeschwerdeStatus::class,
            'created_at' => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<Beschwerde, $this> */
    public function beschwerde(): BelongsTo
    {
        return $this->belongsTo(Beschwerde::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
