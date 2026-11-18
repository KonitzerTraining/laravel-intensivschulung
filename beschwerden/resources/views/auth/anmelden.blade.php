{{-- Anmeldeseite
     → Handbuch 16.2 „Anmeldung gegen LDAP“ --}}
@extends('layouts.app')

@section('titel', 'Anmelden')

@section('inhalt')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="h3 mb-3">Anmelden</h1>
            <x-meldungen />
            <form method="POST" action="{{ route('anmelden') }}" class="bg-white border rounded p-4" novalidate>
                @csrf
                <x-form.input name="benutzername" label="Benutzername" required autocomplete="username" autofocus
                              hilfe="Ihr Windows-Benutzername, z. B. s.berger" />
                <x-form.input name="password" label="Kennwort" type="password" required autocomplete="current-password" />
                <x-form.checkbox name="merken" label="Angemeldet bleiben" />
                <button type="submit" class="btn btn-primary w-100">Anmelden</button>
            </form>
        </div>
    </div>
@endsection
