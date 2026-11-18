{{-- Eingabemaske „Beschwerde erfassen“
     → Handbuch 12.2 „Form Requests und Validierungsregeln“ --}}
@extends('layouts.app')

@section('titel', 'Beschwerde erfassen')

@section('inhalt')
    <h1 class="h3 mb-3">Beschwerde erfassen</h1>
    <x-meldungen />

    <form method="POST" action="{{ route('beschwerden.store') }}" class="bg-white border rounded p-4" novalidate>
        {{-- @csrf: verstecktes Token gegen Cross-Site Request Forgery – ohne Token antwortet Laravel mit 419 --}}
        @csrf
        @include('beschwerden._formular')
        <button type="submit" class="btn btn-primary">Beschwerde speichern</button>
        <a href="{{ route('beschwerden.index') }}" class="btn btn-link">Abbrechen</a>
    </form>
@endsection
