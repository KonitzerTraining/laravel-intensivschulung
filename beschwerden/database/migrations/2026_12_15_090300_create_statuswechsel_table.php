<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Statusverlauf: jede Änderung wird als eigene Zeile protokolliert (nur anfügen, nie ändern)
// → Handbuch 5.2 „Migrationen“
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statuswechsel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beschwerde_id')->constrained('beschwerden')->cascadeOnDelete();
            $table->string('von_status', 20)->nullable();     // null beim Eingang
            $table->string('nach_status', 20);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('bemerkung')->nullable();
            $table->timestampTz('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statuswechsel');
    }
};
