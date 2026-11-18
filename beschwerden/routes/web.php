<?php

// Routen für die Weboberfläche (Session, Cookies, CSRF-Schutz)
// → Handbuch 3.2 „Routing“

use App\Http\Controllers\AnmeldungController;
use App\Http\Controllers\BeschwerdeController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\StartseiteController;
use App\Http\Controllers\StatuswechselController;
use Illuminate\Support\Facades\Route;

// Nur für Gäste: Anmeldung
// → Handbuch 16.2 „Anmeldung gegen LDAP“
Route::middleware('guest')->group(function () {
    Route::get('/anmelden', [AnmeldungController::class, 'formular'])->name('anmelden');
    Route::post('/anmelden', [AnmeldungController::class, 'anmelden']);
});

// Alles andere nur nach Anmeldung (Middleware „auth“)
Route::middleware('auth')->group(function () {
    Route::post('/abmelden', [AnmeldungController::class, 'abmelden'])->name('abmelden');

    Route::get('/', [StartseiteController::class, 'index'])->name('start');
    Route::get('/ablauf', [StartseiteController::class, 'ablauf'])->name('ablauf');

    // Export vor der Resource-Route, sonst hielte Laravel „export“ für eine ID
    Route::get('/beschwerden/export', [ExportController::class, 'erstellen'])->name('beschwerden.export');
    Route::get('/exporte', [ExportController::class, 'index'])->name('exporte.index');
    Route::get('/exporte/{export}/herunterladen', [ExportController::class, 'herunterladen'])->name('exporte.herunterladen');

    // Resource-Route: legt index, create, store, show, edit, update an (ohne destroy)
    // → Handbuch 12.1 „Der Weg eines Formulars“
    Route::resource('beschwerden', BeschwerdeController::class)
        ->except('destroy')
        ->parameters(['beschwerden' => 'beschwerde']);

    Route::post('/beschwerden/{beschwerde}/status', StatuswechselController::class)->name('beschwerden.status');
});
