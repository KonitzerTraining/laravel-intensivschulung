<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Enums\BeschwerdeStatus;
use DomainException;

// Eigene Exception für eine fachliche Regelverletzung
// → Handbuch 7.4 „Exceptions und Fehlerbehandlung“
final class UngueltigerStatuswechsel extends DomainException
{
    // Benannter Konstruktor: liest sich im Aufruf wie ein Satz
    public static function von(BeschwerdeStatus $von, BeschwerdeStatus $nach): self
    {
        return new self(sprintf(
            'Der Status kann nicht von „%s“ auf „%s“ wechseln.',
            $von->label(),
            $nach->label(),
        ));
    }
}
