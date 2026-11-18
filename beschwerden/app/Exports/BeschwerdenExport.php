<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Beschwerde;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// Excel-Export mit Laravel Excel: jede „Concern“-Schnittstelle schaltet eine Fähigkeit zu
// FromQuery    – Daten kommen blockweise aus einer Abfrage (spart Speicher)
// WithHeadings – erste Zeile mit Spaltenüberschriften
// WithMapping  – jede Beschwerde wird in eine Zeile umgewandelt
// → Handbuch 15.2 „Exporte mit Laravel Excel“
class BeschwerdenExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    /** @param  array<string, mixed>  $filter  dieselben Filter wie in der Tabelle */
    public function __construct(private readonly array $filter = []) {}

    public function query(): Builder
    {
        return Beschwerde::query()
            ->with(['kategorie', 'fachbereich'])
            ->gefiltert($this->filter)
            ->orderBy('eingegangen_am');
    }

    /** @return list<string> */
    public function headings(): array
    {
        return ['Aktenzeichen', 'Eingang', 'Betreff', 'Kategorie', 'Fachbereich', 'Status', 'Frist', 'Überfällig'];
    }

    /**
     * @param  Beschwerde  $beschwerde
     * @return list<mixed>
     */
    public function map($beschwerde): array
    {
        return [
            $beschwerde->aktenzeichen,
            $beschwerde->eingegangen_am->format('d.m.Y'),
            $beschwerde->betreff,
            $beschwerde->kategorie->name,
            $beschwerde->fachbereich->name,
            $beschwerde->status->label(),
            $beschwerde->frist_bis->format('d.m.Y'),
            $beschwerde->ist_ueberfaellig ? 'ja' : 'nein',
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');                 // Kopfzeile bleibt beim Scrollen stehen
        $sheet->setAutoFilter('A1:H1');

        return [1 => ['font' => ['bold' => true]]];
    }
}
