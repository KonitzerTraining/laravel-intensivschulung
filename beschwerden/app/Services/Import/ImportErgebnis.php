<?php

declare(strict_types=1);

namespace App\Services\Import;

// → Handbuch 9.3 „DTOs mit readonly-Klassen“
final readonly class ImportErgebnis
{
    public function __construct(
        public int $uebernommen,
        public int $uebersprungen,
    ) {}
}
