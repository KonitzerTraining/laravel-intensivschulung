<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Benutzer bekommen Rolle, Fachbereich und die Spalten, die LdapRecord zum Abgleich braucht
// → Handbuch 16.2 „Anmeldung gegen LDAP“ und 16.3 „Rollen, Policies und Gates“
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('benutzername', 100)->nullable()->unique();   // uid im LDAP
            $table->string('rolle', 20)->default('sachbearbeitung');
            $table->foreignId('fachbereich_id')->nullable()->constrained('fachbereiche')->nullOnDelete();
            $table->string('guid')->nullable()->unique();                 // eindeutige ID aus dem LDAP
            $table->string('domain')->nullable();                         // Name der LDAP-Verbindung
        });

        // Wer bearbeitet die Beschwerde gerade? (ab Tag 4)
        Schema::table('beschwerden', function (Blueprint $table) {
            $table->foreignId('bearbeitung_id')->nullable()->after('fachbereich_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('beschwerden', fn (Blueprint $t) => $t->dropConstrainedForeignId('bearbeitung_id'));
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('fachbereich_id');
            $table->dropColumn(['benutzername', 'rolle', 'guid', 'domain']);
        });
    }
};
