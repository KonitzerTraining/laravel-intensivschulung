<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Beschwerde;
use Illuminate\View\View;

// Liste der Beschwerden – Stand Tag 2: die neuesten 25, ohne Filter
// → Handbuch 6.7 „Eager Loading und das N+1-Problem“
class BeschwerdeController extends Controller
{
    public function index(): View
    {
        // with([...]) lädt Kategorie und Fachbereich in je EINER weiteren Abfrage (Eager Loading).
        // Ohne with() käme pro Zeile eine eigene Abfrage hinzu: 1 + 2 × 25 = 51 statt 3 Abfragen.
        $beschwerden = Beschwerde::with(['kategorie', 'fachbereich'])
            ->latest('eingegangen_am')
            ->limit(25)
            ->get();

        return view('beschwerden.index', compact('beschwerden'));
    }
}
