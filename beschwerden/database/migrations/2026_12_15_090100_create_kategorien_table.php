<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// → Handbuch 5.2 „Migrationen“
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategorien', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            // Fremdschlüssel: Kategorie gehört zu einem Fachbereich; Löschen nur, wenn keine Kategorie mehr verweist
            $table->foreignId('fachbereich_id')->constrained('fachbereiche')->restrictOnDelete();
            $table->unsignedSmallInteger('frist_tage')->default(14);
            $table->timestamps();
        });

        // CHECK-Constraint: die Datenbank schützt die Regel auch vor fremden Programmen
        // → Handbuch 5.4 „PostgreSQL-Besonderheiten“
        DB::statement('ALTER TABLE kategorien ADD CONSTRAINT kategorien_frist_positiv CHECK (frist_tage BETWEEN 1 AND 365)');
    }

    public function down(): void
    {
        Schema::dropIfExists('kategorien');
    }
};
