<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\UngueltigerStatuswechsel;
use App\Http\Requests\StatuswechselRequest;
use App\Models\Beschwerde;
use App\Services\BeschwerdeService;
use Illuminate\Http\RedirectResponse;

// Single Action Controller: nur __invoke(), eine Aufgabe
// → Handbuch 12.4 „Auswahllisten und Master-Detail“
class StatuswechselController extends Controller
{
    public function __invoke(StatuswechselRequest $request, Beschwerde $beschwerde, BeschwerdeService $service): RedirectResponse
    {
        try {
            $service->statusWechseln($beschwerde, $request->neuerStatus(), $request->user(), $request->input('bemerkung'));
        } catch (UngueltigerStatuswechsel $e) {
            // Fachlicher Fehler → als Formularfehler zurück an die Maske
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return redirect()
            ->route('beschwerden.show', $beschwerde)
            ->with('erfolg', "Status geändert auf „{$beschwerde->status->label()}“.");
    }
}
