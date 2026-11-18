<?php

// Routen für die Weboberfläche (Session, Cookies, CSRF-Schutz)
// → Handbuch 3.2 „Routing“

use App\Http\Controllers\BeschwerdeController;
use App\Http\Controllers\StartseiteController;
use App\Http\Controllers\StatuswechselController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StartseiteController::class, 'index'])->name('start');
Route::get('/ablauf', [StartseiteController::class, 'ablauf'])->name('ablauf');

// Resource-Route: legt index, create, store, show, edit, update an (ohne destroy)
// parameters(): der URL-Platzhalter heißt {beschwerde}, nicht {beschwerden}
// → Handbuch 12.1 „Der Weg eines Formulars“
Route::resource('beschwerden', BeschwerdeController::class)
    ->except('destroy')
    ->parameters(['beschwerden' => 'beschwerde']);

Route::post('/beschwerden/{beschwerde}/status', StatuswechselController::class)->name('beschwerden.status');
