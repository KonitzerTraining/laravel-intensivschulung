<?php

// Eigene Konfiguration der Anwendung – Zugriff mit config('beschwerden.kommune')
// → Handbuch 3.4 „Konfiguration über .env und config“

return [
    // Name der Kommune, erscheint im Kopf jeder Seite
    'kommune' => env('BESCHWERDEN_KOMMUNE', 'Stadt Musterstadt'),

    // Präfix für Aktenzeichen, z. B. BES-2026-00042
    'aktenzeichen_prefix' => env('BESCHWERDEN_PREFIX', 'BES'),

    // Standardfrist in Tagen, wenn eine Kategorie keine eigene Frist hat
    'standardfrist_tage' => (int) env('BESCHWERDEN_STANDARDFRIST', 14),

    // Einträge pro Seite in Tabellen
    'pro_seite' => 15,

    // Bis zu so vielen Zeilen wird sofort exportiert, darüber im Hintergrund (Queue)
    // → Handbuch 15.3 „Große Exporte als Queue-Job“
    'export_sofort_max' => (int) env('BESCHWERDEN_EXPORT_SOFORT_MAX', 1000),
];
