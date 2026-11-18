{{-- Startseite – erbt das Layout und füllt den Abschnitt „inhalt“
     → Handbuch 4.2 „Layouts mit @extends und @yield“ --}}
@extends('layouts.app')

@section('titel', 'Start')

@section('inhalt')
    <div class="p-4 p-md-5 mb-4 bg-white border rounded-3">
        {{-- {{ }} gibt aus und maskiert HTML automatisch (Schutz vor XSS) --}}
        <h1 class="display-6">Beschwerdemanagement der {{ $kommune }}</h1>
        <p class="lead">Beschwerden von Bürgerinnen und Bürgern erfassen, zuständig verteilen und nachvollziehbar abschließen.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('ablauf') }}">So läuft eine Beschwerde ab</a>
    </div>
@endsection
