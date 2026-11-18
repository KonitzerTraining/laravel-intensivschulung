{{-- Schleife über ein assoziatives Array mit @foreach
     → Handbuch 4.3 „Ausgabe, Schleifen und Escaping“ --}}
@extends('layouts.app')

@section('titel', 'Ablauf')

@section('inhalt')
    <h1 class="h3 mb-4">So läuft eine Beschwerde ab</h1>

    <ol class="list-group list-group-numbered">
        @foreach ($schritte as $schritt => $beschreibung)
            <li class="list-group-item">
                <strong>{{ $schritt }}:</strong> {{ $beschreibung }}
            </li>
        @endforeach
    </ol>
@endsection
