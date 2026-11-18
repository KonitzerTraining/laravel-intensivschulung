{{-- Grundlayout aller Seiten – Kindseiten füllen @yield('inhalt')
     → Handbuch 4.2 „Layouts mit @extends und @yield“ --}}
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Jede Seite setzt einen eigenen Titel (BITV: Seitentitel) --}}
    <title>@yield('titel', 'Start') – {{ config('beschwerden.kommune') }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <a href="#inhalt" class="sprunglink">Zum Inhalt springen</a>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark bg-primary" aria-label="Hauptnavigation">
            <div class="container">
                <a class="navbar-brand fw-semibold" href="{{ route('start') }}">
                    Beschwerden · {{ config('beschwerden.kommune') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation"
                        aria-controls="navigation" aria-expanded="false" aria-label="Navigation umschalten">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navigation">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link @if (request()->routeIs('beschwerden.*')) active @endif"
                               @if (request()->routeIs('beschwerden.*')) aria-current="page" @endif
                               href="{{ route('beschwerden.index') }}">Beschwerden</a>
                        </li>
                        <li class="nav-item">
                            {{-- request()->routeIs() markiert den aktiven Menüpunkt --}}
                            <a class="nav-link @if (request()->routeIs('ablauf')) active @endif"
                               @if (request()->routeIs('ablauf')) aria-current="page" @endif
                               href="{{ route('ablauf') }}">Ablauf</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="inhalt" class="container py-4">
        @yield('inhalt')
    </main>

    <footer class="container py-3 border-top text-body-secondary small">
        {{ config('beschwerden.kommune') }} · Beschwerdemanagement · Schulungsprojekt
    </footer>
</body>
</html>
