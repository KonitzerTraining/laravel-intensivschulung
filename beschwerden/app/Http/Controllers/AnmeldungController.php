<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

// Anmeldung mit Benutzername und Kennwort – gegen LDAP oder lokale Konten (AUTH_PROVIDER)
// → Handbuch 16.2 „Anmeldung gegen LDAP“
class AnmeldungController extends Controller
{
    public function formular(): View
    {
        return view('auth.anmelden');
    }

    public function anmelden(Request $request): RedirectResponse
    {
        $daten = $request->validate([
            'benutzername' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        // Schutz gegen Durchprobieren von Kennwörtern: 5 Versuche pro Minute
        // → Handbuch 16.4 „OWASP Top 10 im Laravel-Kontext“
        $schluessel = Str::lower($daten['benutzername']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($schluessel, 5)) {
            throw ValidationException::withMessages([
                'benutzername' => __('auth.throttle', ['seconds' => RateLimiter::availableIn($schluessel)]),
            ]);
        }

        // Im LDAP heißt der Benutzername „uid“, in der Datenbank „benutzername“
        $feld = config('auth.guards.web.provider') === 'ldap' ? 'uid' : 'benutzername';

        if (! Auth::attempt([$feld => $daten['benutzername'], 'password' => $daten['password']], $request->boolean('merken'))) {
            RateLimiter::hit($schluessel);
            throw ValidationException::withMessages(['benutzername' => __('auth.failed')]);
        }

        RateLimiter::clear($schluessel);
        // Neue Session-ID nach der Anmeldung verhindert Session Fixation
        $request->session()->regenerate();

        return redirect()->intended(route('start'));
    }

    public function abmelden(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('anmelden');
    }
}
