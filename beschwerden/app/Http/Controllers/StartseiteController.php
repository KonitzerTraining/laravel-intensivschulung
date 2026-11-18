<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

// Ein Controller bündelt zusammengehörige Aktionen; jede öffentliche Methode ist eine Aktion
// → Handbuch 3.3 „Controller, Request und Response“
class StartseiteController extends Controller
{
    public function index(): View
    {
        // view('start', [...]) rendert resources/views/start.blade.php
        return view('start', [
            'kommune' => config('beschwerden.kommune'),
        ]);
    }

    public function ablauf(): View
    {
        // Assoziatives Array wird in der View als $schritte verfügbar
        $schritte = [
            'Eingang' => 'Die Beschwerde wird erfasst und erhält ein Aktenzeichen.',
            'Prüfung' => 'Die Sachbearbeitung prüft Zuständigkeit und Dringlichkeit.',
            'Bearbeitung' => 'Der zuständige Fachbereich kümmert sich um die Ursache.',
            'Abschluss' => 'Die Beschwerde wird erledigt oder begründet abgelehnt.',
        ];

        return view('ablauf', compact('schritte'));
    }
}
