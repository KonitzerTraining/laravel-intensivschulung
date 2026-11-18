{{-- Erfolgsmeldung nach Weiterleitung (Flash-Daten aus der Session)
     role="status" lässt Screenreader die Meldung vorlesen
     → Handbuch 12.3 „Fehlermeldungen und alte Eingaben“ --}}
@if (session('erfolg'))
    <div class="alert alert-success" role="status">{{ session('erfolg') }}</div>
@endif

{{-- Fehlerübersicht oben im Formular (BITV: Fehler erkennbar und beschrieben) --}}
@if ($errors->any())
    <div class="alert alert-danger" role="alert" tabindex="-1" id="fehleruebersicht">
        <h2 class="h6">Bitte prüfen Sie Ihre Eingaben:</h2>
        <ul class="mb-0">
            @foreach ($errors->keys() as $feld)
                <li><a href="#{{ $feld }}" class="alert-link">{{ $errors->first($feld) }}</a></li>
            @endforeach
        </ul>
    </div>
@endif
