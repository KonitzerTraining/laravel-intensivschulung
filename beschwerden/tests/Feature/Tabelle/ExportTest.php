<?php

declare(strict_types=1);

namespace Tests\Feature\Tabelle;

use App\Exports\BeschwerdenExport;
use App\Jobs\BeschwerdenExportieren;
use App\Models\Beschwerde;
use App\Models\Export;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

// → Handbuch 15 „Excel-Export“
class ExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_kleiner_export_wird_sofort_heruntergeladen(): void
    {
        Excel::fake();   // keine echte Datei – nur prüfen, was erzeugt würde
        $this->alsLeitung();
        Beschwerde::factory()->count(3)->create();

        $this->get(route('beschwerden.export'))->assertOk();

        Excel::assertDownloaded('beschwerden-'.now()->format('Y-m-d-His').'.xlsx',
            fn (BeschwerdenExport $export) => $export->query()->count() === 3);
    }

    public function test_export_uebernimmt_den_filter(): void
    {
        Beschwerde::factory()->create(['betreff' => 'Laterne defekt']);
        Beschwerde::factory()->create(['betreff' => 'Müll']);

        $export = new BeschwerdenExport(['q' => 'laterne']);

        $this->assertSame(1, $export->query()->count());
        $this->assertSame('Laterne defekt', $export->map($export->query()->first())[2]);
    }

    public function test_grosser_export_laeuft_als_queue_job(): void
    {
        Queue::fake();
        config(['beschwerden.export_sofort_max' => 2]);
        $this->alsLeitung();
        Beschwerde::factory()->count(3)->create();

        $this->get(route('beschwerden.export'))->assertRedirect(route('exporte.index'));

        Queue::assertPushed(BeschwerdenExportieren::class);
        $this->assertDatabaseHas('exporte', ['status' => 'wartend']);
    }

    public function test_job_schreibt_datei_und_meldet_fertig(): void
    {
        Storage::fake('local');
        $user = User::factory()->leitung()->create();
        Beschwerde::factory()->count(2)->create();
        $export = Export::create(['user_id' => $user->id, 'dateiname' => 'test.xlsx']);

        (new BeschwerdenExportieren($export))->handle();

        $this->assertTrue($export->fresh()->istFertig());
        Storage::disk('local')->assertExists($export->fresh()->pfad);
    }

    public function test_sachbearbeitung_darf_nicht_exportieren(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('beschwerden.export'))->assertForbidden();
    }

    public function test_fremde_exporte_sind_nicht_abrufbar(): void
    {
        $fremder = User::factory()->leitung()->create();
        $export = Export::create(['user_id' => $fremder->id, 'dateiname' => 'x.xlsx', 'pfad' => 'exporte/x.xlsx', 'status' => 'fertig']);
        $this->alsLeitung();

        $this->get(route('exporte.herunterladen', $export))->assertNotFound();
    }
}
