<?php

declare(strict_types=1);

namespace Kern;

// Datei src/Kategorie.php ↔ Klasse Kern\Kategorie – genau das regelt PSR-4
final class Kategorie
{
    public function __construct(
        public readonly string $name,
        public readonly int $fristTage = 14,
    ) {
    }
}
