<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration = Schemaänderung als Code, versioniert im Git
// → Handbuch 5.2 „Migrationen“
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fachbereiche', function (Blueprint $table) {
            $table->id();                                  // bigint mit Sequenz (PostgreSQL: GENERATED … AS IDENTITY)
            $table->string('kuerzel', 10)->unique();       // z. B. „66“ oder „TBA“
            $table->string('name', 100);
            $table->string('email')->nullable();
            $table->boolean('aktiv')->default(true);
            $table->timestamps();                          // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fachbereiche');
    }
};
