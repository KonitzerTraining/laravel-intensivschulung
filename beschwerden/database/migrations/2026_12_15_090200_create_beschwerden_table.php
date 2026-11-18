<?php

use App\Enums\BeschwerdeStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Haupttabelle der Fachanwendung
// → Handbuch 5.2 „Migrationen“ und 5.4 „PostgreSQL-Besonderheiten“
return new class extends Migration
{
    public function up(): void
    {
        // Eigene Sequenz für die laufende Nummer im Aktenzeichen (BES-2026-00042)
        DB::statement('CREATE SEQUENCE IF NOT EXISTS beschwerden_aktenzeichen_seq START 1');

        Schema::create('beschwerden', function (Blueprint $table) {
            $table->id();
            $table->string('aktenzeichen', 20)->unique();
            $table->string('betreff', 200);
            $table->text('beschreibung');
            $table->string('ort', 200)->nullable();
            $table->string('eingangskanal', 20);
            $table->string('status', 20)->default(BeschwerdeStatus::Eingegangen->value)->index();
            $table->string('prioritaet', 10)->default('normal');

            $table->foreignId('kategorie_id')->constrained('kategorien')->restrictOnDelete();
            $table->foreignId('fachbereich_id')->constrained('fachbereiche')->restrictOnDelete();

            // Bürgerdaten sind freiwillig – anonyme Beschwerden sind erlaubt
            $table->string('buerger_name', 150)->nullable();
            $table->string('buerger_email')->nullable();
            $table->string('buerger_telefon', 50)->nullable();
            $table->boolean('rueckmeldung_erwuenscht')->default(false);

            $table->timestampTz('eingegangen_am');           // mit Zeitzone (timestamptz)
            $table->date('frist_bis');
            $table->timestampTz('abgeschlossen_am')->nullable();

            $table->jsonb('zusatzdaten')->nullable();          // jsonb: JSON, indizierbar – typisch PostgreSQL
            $table->timestampsTz();
            $table->softDeletesTz();                           // deleted_at statt echtem Löschen
        });

        // Nur gültige Statuswerte – Liste direkt aus dem Enum
        $werte = collect(BeschwerdeStatus::cases())->map(fn ($s) => "'{$s->value}'")->implode(', ');
        DB::statement("ALTER TABLE beschwerden ADD CONSTRAINT beschwerden_status_gueltig CHECK (status IN ($werte))");
    }

    public function down(): void
    {
        Schema::dropIfExists('beschwerden');
        DB::statement('DROP SEQUENCE IF EXISTS beschwerden_aktenzeichen_seq');
    }
};
