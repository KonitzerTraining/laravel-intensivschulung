{{-- Tabelle der Beschwerden – Stand Tag 2
     → Handbuch 6.7 „Eager Loading und das N+1-Problem“ --}}
@extends('layouts.app')

@section('titel', 'Beschwerden')

@section('inhalt')
    <h1 class="h3 mb-3">Beschwerden</h1>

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
                        <td class="text-nowrap">{{ $beschwerde->aktenzeichen }}</td>
                        <td>{{ $beschwerde->betreff }}</td>
                        {{-- Zugriff auf die Relation wie auf eine Eigenschaft --}}
                        <td>{{ $beschwerde->kategorie->name }}</td>
                        <td>{{ $beschwerde->fachbereich->name }}</td>
                        <td><span class="badge text-bg-{{ $beschwerde->status->farbe() }}">{{ $beschwerde->status->label() }}</span></td>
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
