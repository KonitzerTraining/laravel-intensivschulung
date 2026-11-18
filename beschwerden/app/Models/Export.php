<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Ein im Hintergrund erzeugter Excel-Export
// → Handbuch 15.3 „Große Exporte als Queue-Job“
/**
 * @property int $id
 * @property int $user_id
 * @property string $dateiname
 * @property string|null $pfad
 * @property array<string, mixed>|null $filter
 * @property string $status
 */
#[Table('exporte')]
#[Fillable(['user_id', 'dateiname', 'pfad', 'filter', 'status', 'fertig_am'])]
class Export extends Model
{
    protected function casts(): array
    {
        return ['filter' => 'array', 'fertig_am' => 'immutable_datetime'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function istFertig(): bool
    {
        return $this->status === 'fertig';
    }
}
