<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Exports\BeschwerdenExport;
use App\Models\Export;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

// Queue-Job: läuft nicht im Web-Request, sondern im Worker (php artisan queue:work).
// Der Browser bekommt sofort eine Antwort, die Datei entsteht im Hintergrund.
// → Handbuch 15.3 „Große Exporte als Queue-Job“
class BeschwerdenExportieren implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;          // bei Fehler einmal wiederholen

    public int $timeout = 600;      // höchstens 10 Minuten

    // Nur die ID wird in die Queue geschrieben; das Modell wird beim Ausführen neu geladen
    public function __construct(public Export $export) {}

    public function handle(): void
    {
        $pfad = 'exporte/'.$this->export->id.'-'.$this->export->dateiname;

        Excel::store(new BeschwerdenExport($this->export->filter ?? []), $pfad, 'local');

        $this->export->update(['pfad' => $pfad, 'status' => 'fertig', 'fertig_am' => now()]);
    }

    public function failed(?Throwable $fehler): void
    {
        $this->export->update(['status' => 'fehler']);
    }
}
