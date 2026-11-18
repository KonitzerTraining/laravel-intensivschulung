<?php

use App\Http\Middleware\Sicherheitsheader;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Eigene Middleware für alle Antworten
        // → Handbuch 16.4 „OWASP Top 10 im Laravel-Kontext“
        $middleware->append(Sicherheitsheader::class);

        // Kurznamen für die Fähigkeiten-Prüfung der API-Tokens
        // → Handbuch 17.4 „Token-Authentifizierung mit Sanctum“
        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
        ]);

        // Nicht angemeldet? Dann zur Anmeldeseite (API-Aufrufe bekommen stattdessen 401)
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('api/*') ? null : route('anmelden'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
