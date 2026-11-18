<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\BeschwerdeStatistik;
use Illuminate\View\View;

// Ein Controller bündelt zusammengehörige Aktionen; jede öffentliche Methode ist eine Aktion
// → Handbuch 3.3 „Controller, Request und Response“
class StartseiteController extends Controller
{
    // Laravel erzeugt BeschwerdeStatistik automatisch und übergibt sie (Method Injection)
    public function index(BeschwerdeStatistik $statistik): View
    {
        return view('start', [
            'kommune' => config('beschwerden.kommune'),
            'jeStatus' => $statistik->anzahlJeStatus(),
            'jeFachbereich' => $statistik->lageJeFachbereich(),
            'anteilUeberfaellig' => $statistik->anteilUeberfaellig(),
        ]);
    }

    public function ablauf(): View
    {
        $schritte = [
            'Eingang' => 'Die Beschwerde wird erfasst und erhält ein Aktenzeichen.',
            'Prüfung' => 'Die Sachbearbeitung prüft Zuständigkeit und Dringlichkeit.',
            'Bearbeitung' => 'Der zuständige Fachbereich kümmert sich um die Ursache.',
            'Abschluss' => 'Die Beschwerde wird erledigt oder begründet abgelehnt.',
        ];

        return view('ablauf', compact('schritte'));
    }
}
