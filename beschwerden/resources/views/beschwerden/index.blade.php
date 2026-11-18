{{-- Tabelle mit Filter, Suche, Sortierung und Paginierung
     → Handbuch 13 „Tabellen“ --}}
@extends('layouts.app')

@section('titel', 'Beschwerden')

@section('inhalt')
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0 me-auto">Beschwerden</h1>
        @can('exportieren')
            {{-- Export übernimmt die aktuellen Filter aus der URL --}}
            <a href="{{ route('beschwerden.export', request()->query()) }}" class="btn btn-outline-primary">Als Excel exportieren</a>
        @endcan
        @can('create', App\Models\Beschwerde::class)
            <a href="{{ route('beschwerden.create') }}" class="btn btn-primary">Beschwerde erfassen</a>
        @endcan
    </div>
    <x-meldungen />

    {{-- GET-Formular: Filter landen in der URL – Ergebnis ist verlinkbar und lässt sich mit „Zurück“ erreichen --}}
    <form method="GET" action="{{ route('beschwerden.index') }}" class="bg-white border rounded p-3 mb-3" role="search" aria-label="Beschwerden filtern">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="q" class="form-label">Suche</label>
                <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control" placeholder="Aktenzeichen, Betreff, Ort …">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">alle</option>
                    @foreach (App\Enums\BeschwerdeStatus::optionen() as $wert => $text)
                        <option value="{{ $wert }}" @selected(($filter['status'] ?? '') === $wert)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="fachbereich_id" class="form-label">Fachbereich</label>
                <select id="fachbereich_id" name="fachbereich_id" class="form-select">
                    <option value="">alle</option>
                    @foreach ($fachbereiche as $id => $name)
                        <option value="{{ $id }}" @selected((string) ($filter['fachbereich_id'] ?? '') === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="kategorie_id" class="form-label">Kategorie</label>
                <select id="kategorie_id" name="kategorie_id" class="form-select">
                    <option value="">alle</option>
                    @foreach ($kategorien as $id => $name)
                        <option value="{{ $id }}" @selected((string) ($filter['kategorie_id'] ?? '') === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <div class="form-check mb-2">
                    <input type="checkbox" id="ueberfaellig" name="ueberfaellig" value="1" class="form-check-input" @checked($filter['ueberfaellig'] ?? false)>
                    <label for="ueberfaellig" class="form-check-label">nur überfällige</label>
                </div>
                <button type="submit" class="btn btn-primary">Filtern</button>
                <a href="{{ route('beschwerden.index') }}" class="btn btn-link px-1">zurücksetzen</a>
            </div>
        </div>
    </form>

    <div class="table-responsive bg-white border rounded">
        <table class="table table-hover align-middle mb-0">
            {{-- Die Beschriftung nennt die Trefferzahl – hilfreich für Screenreader --}}
            <caption class="px-3">{{ $beschwerden->total() }} Beschwerden gefunden, Seite {{ $beschwerden->currentPage() }} von {{ $beschwerden->lastPage() }}</caption>
            <thead>
                <tr>
                    <x-sortier-link spalte="aktenzeichen" :$sortierung :$richtung>Aktenzeichen</x-sortier-link>
                    <x-sortier-link spalte="betreff" :$sortierung :$richtung>Betreff</x-sortier-link>
                    <th scope="col">Kategorie</th>
                    <th scope="col">Fachbereich</th>
                    <x-sortier-link spalte="status" :$sortierung :$richtung>Status</x-sortier-link>
                    <x-sortier-link spalte="eingegangen_am" :$sortierung :$richtung>Eingang</x-sortier-link>
                    <x-sortier-link spalte="frist_bis" :$sortierung :$richtung>Frist</x-sortier-link>
                </tr>
            </thead>
            <tbody>
                @forelse ($beschwerden as $beschwerde)
                    <tr>
                        <td class="text-nowrap"><a href="{{ route('beschwerden.show', $beschwerde) }}">{{ $beschwerde->aktenzeichen }}</a></td>
                        <td>{{ $beschwerde->betreff }}</td>
                        <td>{{ $beschwerde->kategorie->name }}</td>
                        <td>{{ $beschwerde->fachbereich->name }}</td>
                        <td><x-status-badge :status="$beschwerde->status" /></td>
                        <td class="text-nowrap">{{ $beschwerde->eingegangen_am->format('d.m.Y') }}</td>
                        <td class="text-nowrap">
                            {{ $beschwerde->frist_bis->format('d.m.Y') }}
                            {{-- Nicht nur Farbe: zusätzlich Text, damit die Information auch ohne Farbsehen ankommt --}}
                            @if ($beschwerde->ist_ueberfaellig)
                                <span class="badge text-bg-danger">überfällig</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Keine Beschwerden gefunden.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <nav class="mt-3" aria-label="Seiten">
        {{ $beschwerden->links() }}
    </nav>
@endsection
