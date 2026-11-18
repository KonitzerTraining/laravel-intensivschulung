{{-- Tabelle der Beschwerden – Stand Tag 2
     → Handbuch 6.7 „Eager Loading und das N+1-Problem“ --}}
@extends('layouts.app')

@section('titel', 'Beschwerden')

@section('inhalt')
    <div class="d-flex align-items-center mb-3">
        <h1 class="h3 mb-0">Beschwerden</h1>
        <a href="{{ route('beschwerden.create') }}" class="btn btn-primary ms-auto">Beschwerde erfassen</a>
    </div>
    <x-meldungen />

    <div class="table-responsive bg-white border rounded">
        <table class="table table-hover align-middle mb-0">
            <caption class="px-3">Die 25 zuletzt eingegangenen Beschwerden</caption>
            <thead>
                <tr>
                    <th scope="col">Aktenzeichen</th>
                    <th scope="col">Betreff</th>
                    <th scope="col">Kategorie</th>
                    <th scope="col">Fachbereich</th>
                    <th scope="col">Status</th>
                    <th scope="col">Frist</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($beschwerden as $beschwerde)
                    <tr>
                        <td class="text-nowrap"><a href="{{ route('beschwerden.show', $beschwerde) }}">{{ $beschwerde->aktenzeichen }}</a></td>
                        <td>{{ $beschwerde->betreff }}</td>
                        {{-- Zugriff auf die Relation wie auf eine Eigenschaft --}}
                        <td>{{ $beschwerde->kategorie->name }}</td>
                        <td>{{ $beschwerde->fachbereich->name }}</td>
                        <td><x-status-badge :status="$beschwerde->status" /></td>
                        <td class="text-nowrap @if ($beschwerde->ist_ueberfaellig) text-danger fw-semibold @endif">
                            {{ $beschwerde->frist_bis->format('d.m.Y') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Keine Beschwerden vorhanden.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
