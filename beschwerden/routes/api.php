<?php

// API-Routen: zustandslos, ohne Session und CSRF, Präfix /api
// Authentifizierung mit Sanctum-Token im Header:  Authorization: Bearer <token>
// → Handbuch 17.2 „API-Routen und Controller“ und 17.4 „Token-Authentifizierung mit Sanctum“

use App\Http\Controllers\Api\BeschwerdeApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->middleware('auth:sanctum')->group(function () {
    // Lesen braucht die Fähigkeit „beschwerden:lesen“, Schreiben „beschwerden:schreiben“
    Route::middleware('abilities:beschwerden:lesen')->group(function () {
        Route::get('/beschwerden', [BeschwerdeApiController::class, 'index'])->name('beschwerden.index');
        Route::get('/beschwerden/{beschwerde}', [BeschwerdeApiController::class, 'show'])->name('beschwerden.show');
    });

    Route::middleware('abilities:beschwerden:schreiben')->group(function () {
        Route::post('/beschwerden', [BeschwerdeApiController::class, 'store'])->name('beschwerden.store');
        Route::patch('/beschwerden/{beschwerde}/status', [BeschwerdeApiController::class, 'status'])->name('beschwerden.status');
    });
});
