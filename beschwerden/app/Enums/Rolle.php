<?php

declare(strict_types=1);

namespace App\Enums;

// Rollen der Anwendung – entscheiden zusammen mit der Policy, wer was darf
// → Handbuch 16.3 „Rollen, Policies und Gates“
enum Rolle: string
{
    case Sachbearbeitung = 'sachbearbeitung';
    case Leitung = 'leitung';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Sachbearbeitung => 'Sachbearbeitung',
            self::Leitung => 'Leitung',
            self::Admin => 'Administration',
        };
    }
}
