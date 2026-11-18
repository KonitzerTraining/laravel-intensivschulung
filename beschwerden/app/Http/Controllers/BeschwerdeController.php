<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Data\NeueBeschwerde;
use App\Enums\Eingangskanal;
use App\Enums\Prioritaet;
use App\Http\Requests\BeschwerdeRequest;
use App\Models\Beschwerde;
use App\Models\Fachbereich;
use App\Services\BeschwerdeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

// Resource-Controller: index, create, store, show, edit, update
// → Handbuch 12.1 „Der Weg eines Formulars“
class BeschwerdeController extends Controller
{
    // Constructor Injection: der Service steht allen Aktionen zur Verfügung
    // → Handbuch 9.2 „Service-Klassen und Dependency Injection“
    public function __construct(private readonly BeschwerdeService $service) {}

    public function index(): View
    {
        // with([...]) lädt Kategorie und Fachbereich in je EINER weiteren Abfrage (Eager Loading)
        // → Handbuch 6.7 „Eager Loading und das N+1-Problem“
        $beschwerden = Beschwerde::with(['kategorie', 'fachbereich'])
            ->latest('eingegangen_am')
            ->limit(25)
            ->get();

        return view('beschwerden.index', compact('beschwerden'));
    }

    public function create(): View
    {
        return view('beschwerden.create', $this->auswahllisten() + ['beschwerde' => new Beschwerde]);
    }

    // BeschwerdeRequest validiert, bevor diese Methode überhaupt läuft
    public function store(BeschwerdeRequest $request): RedirectResponse
    {
        $beschwerde = $this->service->erfassen(
            NeueBeschwerde::ausArray($request->validated()),
            $request->user(),
        );

        // Post/Redirect/Get: nach dem Speichern weiterleiten, damit F5 nicht doppelt speichert
        return redirect()
            ->route('beschwerden.show', $beschwerde)
            ->with('erfolg', "Beschwerde {$beschwerde->aktenzeichen} wurde erfasst.");
    }

    // Route-Model-Binding: Laravel lädt die Beschwerde zur ID in der URL (oder 404)
    // → Handbuch 12.4 „Auswahllisten und Master-Detail“
    public function show(Beschwerde $beschwerde): View
    {
        $beschwerde->load(['kategorie', 'fachbereich', 'statuswechsel.user']);

        return view('beschwerden.show', compact('beschwerde'));
    }

    public function edit(Beschwerde $beschwerde): View
    {
        return view('beschwerden.edit', $this->auswahllisten() + compact('beschwerde'));
    }

    public function update(BeschwerdeRequest $request, Beschwerde $beschwerde): RedirectResponse
    {
        $beschwerde->update($request->validated());

        return redirect()
            ->route('beschwerden.show', $beschwerde)
            ->with('erfolg', 'Änderungen gespeichert.');
    }

    /**
     * Kategorien gruppiert nach Fachbereich – für <optgroup> in der Auswahlliste.
     *
     * @return array<string, mixed>
     */
    private function auswahllisten(): array
    {
        $kategorien = Fachbereich::aktiv()
            ->with(['kategorien' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Fachbereich $fb) => [$fb->name => $fb->kategorien->pluck('name', 'id')->all()])
            ->all();

        return [
            'kategorien' => $kategorien,
            'kanaele' => Eingangskanal::optionen(),
            'prioritaeten' => Prioritaet::optionen(),
        ];
    }
}
