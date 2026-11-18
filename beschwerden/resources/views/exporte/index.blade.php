{{-- → Handbuch 15.3 „Große Exporte als Queue-Job“ --}}
@extends('layouts.app')

@section('titel', 'Meine Exporte')

@section('inhalt')
    <h1 class="h3 mb-3">Meine Exporte</h1>
    <x-meldungen />

    <div class="table-responsive bg-white border rounded">
        <table class="table mb-0 align-middle">
            <caption class="px-3">Im Hintergrund erstellte Excel-Dateien</caption>
            <thead><tr><th scope="col">Datei</th><th scope="col">Angefordert</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Aktion</span></th></tr></thead>
            <tbody>
                @forelse ($exporte as $export)
                    <tr>
                        <td>{{ $export->dateiname }}</td>
                        <td>{{ $export->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ ['wartend' => 'wird erstellt …', 'fertig' => 'fertig', 'fehler' => 'Fehler'][$export->status] }}</td>
                        <td class="text-end">
                            @if ($export->istFertig())
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('exporte.herunterladen', $export) }}">Herunterladen<span class="visually-hidden"> {{ $export->dateiname }}</span></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Noch keine Exporte.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
