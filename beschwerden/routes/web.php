<?php

// Routen für die Weboberfläche (Session, Cookies, CSRF-Schutz)
// → Handbuch 3.2 „Routing“

use App\Http\Controllers\StartseiteController;
use Illuminate\Support\Facades\Route;

// Route::get(URL, [Controller, Methode])->name(Routenname)
Route::get('/', [StartseiteController::class, 'index'])->name('start');
Route::get('/ablauf', [StartseiteController::class, 'ablauf'])->name('ablauf');
