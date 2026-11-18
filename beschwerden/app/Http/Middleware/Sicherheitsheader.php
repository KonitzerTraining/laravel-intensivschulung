<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Middleware: läuft um jede Anfrage herum und ergänzt Sicherheits-Header in der Antwort
// → Handbuch 16.4 „OWASP Top 10 im Laravel-Kontext“
class Sicherheitsheader
{
    public function handle(Request $request, Closure $next): Response
    {
        $antwort = $next($request);

        $antwort->headers->set('X-Content-Type-Options', 'nosniff');      // kein MIME-Raten
        $antwort->headers->set('X-Frame-Options', 'DENY');                // kein Einbetten (Clickjacking)
        $antwort->headers->set('Referrer-Policy', 'same-origin');

        // Content Security Policy: Skripte, Styles, Bilder nur vom eigenen Server.
        // Im lokalen Betrieb nicht, weil der Vite-Dev-Server von einem anderen Port lädt.
        if (! app()->isLocal()) {
            $antwort->headers->set('Content-Security-Policy', "default-src 'self'; frame-ancestors 'none'; form-action 'self'");
        }

        return $antwort;
    }
}
