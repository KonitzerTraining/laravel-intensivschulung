{{-- Startseite mit Kennzahlen aus BeschwerdeStatistik
     → Handbuch 4.2 „Layouts mit @extends und @yield“, 7.2 „Collections“ --}}
@extends('layouts.app')

@section('titel', 'Start')

@section('inhalt')
    <div class="p-4 mb-4 bg-white border rounded-3">
        <h1 class="h2">Beschwerdemanagement der {{ $kommune }}</h1>
        <p class="lead mb-3">Beschwerden von Bürgerinnen und Bürgern erfassen, zuständig verteilen und nachvollziehbar abschließen.</p>
        <a class="btn btn-primary" href="{{ route('beschwerden.index') }}">Zu den Beschwerden</a>
        <a class="btn btn-outline-primary" href="{{ route('ablauf') }}">So läuft eine Beschwerde ab</a>
    </div>

    <h2 class="h4">Beschwerden nach Status</h2>
    <div class="row row-cols-2 row-cols-md-5 g-3 mb-4">
        @foreach ($jeStatus as $status => $anzahl)
            <div class="col">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <p class="display-6 mb-0">{{ $anzahl }}</p>
                        <p class="card-text">{{ $status }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="h4">Lage in den Fachbereichen</h2>
    <p>{{ number_format($anteilUeberfaellig, 1, ',', '.') }} % der offenen Beschwerden sind überfällig.</p>
    <div class="table-responsive bg-white border rounded">
        <table class="table mb-0">
            <caption class="px-3">Offene und überfällige Beschwerden je Fachbereich</caption>
            <thead>
                <tr><th scope="col">Fachbereich</th><th scope="col" class="text-end">offen</th><th scope="col" class="text-end">überfällig</th></tr>
            </thead>
            <tbody>
                @foreach ($jeFachbereich as $zeile)
                    <tr>
                        <td>{{ $zeile['fachbereich'] }}</td>
                        <td class="text-end">{{ $zeile['offen'] }}</td>
                        <td class="text-end">{{ $zeile['ueberfaellig'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
