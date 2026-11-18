<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exports\BeschwerdenExport;
use App\Jobs\BeschwerdenExportieren;
use App\Models\Beschwerde;
use App\Models\Export;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Excel-Export: kleine Mengen sofort, große Mengen als Queue-Job mit Download-Link
// → Handbuch 15.2 „Exporte mit Laravel Excel“ und 15.3 „Große Exporte als Queue-Job“
class ExportController extends Controller
{
    public function erstellen(Request $request): BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('exportieren');   // 403, wenn das Gate „nein“ sagt

        $filter = $request->only(['q', 'status', 'fachbereich_id', 'kategorie_id', 'ueberfaellig']);
        $dateiname = 'beschwerden-'.now()->format('Y-m-d-His').'.xlsx';

        if (Beschwerde::gefiltert($filter)->count() <= config('beschwerden.export_sofort_max')) {
            return Excel::download(new BeschwerdenExport($filter), $dateiname);
        }

        $export = Export::create([
            'user_id' => $request->user()->id,
            'dateiname' => $dateiname,
            'filter' => $filter,
        ]);
        BeschwerdenExportieren::dispatch($export);

        return redirect()->route('exporte.index')
            ->with('erfolg', 'Der Export wird im Hintergrund erstellt. Sie finden ihn gleich in dieser Liste.');
    }

    public function index(Request $request): View
    {
        $exporte = $request->user()->hasMany(Export::class)->latest()->get();

        return view('exporte.index', compact('exporte'));
    }

    public function herunterladen(Request $request, Export $export): StreamedResponse
    {
        // Nur eigene, fertige Exporte (Broken Access Control vermeiden – OWASP A01)
        abort_unless($export->user_id === $request->user()->id && $export->istFertig(), 404);

        return Storage::disk('local')->download($export->pfad, $export->dateiname);
    }
}
