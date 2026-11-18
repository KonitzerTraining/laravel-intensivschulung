{{-- → Handbuch 12.2 „Form Requests und Validierungsregeln“ --}}
@extends('layouts.app')

@section('titel', 'Beschwerde bearbeiten')

@section('inhalt')
    <h1 class="h3 mb-3">Beschwerde {{ $beschwerde->aktenzeichen }} bearbeiten</h1>
    <x-meldungen />

    <form method="POST" action="{{ route('beschwerden.update', $beschwerde) }}" class="bg-white border rounded p-4" novalidate>
        @csrf
        {{-- HTML-Formulare kennen nur GET und POST; @method('PUT') ergänzt ein verstecktes Feld --}}
        @method('PUT')
        @include('beschwerden._formular')
        <button type="submit" class="btn btn-primary">Änderungen speichern</button>
        <a href="{{ route('beschwerden.show', $beschwerde) }}" class="btn btn-link">Abbrechen</a>
    </form>
@endsection
