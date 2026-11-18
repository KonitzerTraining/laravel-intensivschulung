{{-- Master-Detail: oben die Beschwerde (Master), darunter Statusverlauf und Statuswechsel (Detail)
     → Handbuch 12.4 „Auswahllisten und Master-Detail“ --}}
@extends('layouts.app')

@section('titel', 'Beschwerde '.$beschwerde->aktenzeichen)

@section('inhalt')
    <nav aria-label="Brotkrumen">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('beschwerden.index') }}">Beschwerden</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $beschwerde->aktenzeichen }}</li>
        </ol>
    </nav>

    <x-meldungen />

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <h1 class="h3 mb-0 me-2">{{ $beschwerde->betreff }}</h1>
        <x-status-badge :status="$beschwerde->status" />
        @if ($beschwerde->ist_ueberfaellig)
            <span class="badge text-bg-danger">Frist überschritten</span>
        @endif
        {{-- Schaltfläche nur zeigen, wenn die Policy es erlaubt → Handbuch 16.3 „Rollen, Policies und Gates“ --}}
        @can('update', $beschwerde)
            <a href="{{ route('beschwerden.edit', $beschwerde) }}" class="btn btn-outline-primary btn-sm ms-auto">Bearbeiten</a>
        @endcan
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="bg-white border rounded p-4 h-100" aria-labelledby="angaben">
                <h2 id="angaben" class="h5">Angaben</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-4">Aktenzeichen</dt><dd class="col-sm-8">{{ $beschwerde->aktenzeichen }}</dd>
                    <dt class="col-sm-4">Kategorie</dt><dd class="col-sm-8">{{ $beschwerde->kategorie->name }}</dd>
                    <dt class="col-sm-4">Fachbereich</dt><dd class="col-sm-8">{{ $beschwerde->fachbereich->name }}</dd>
                    <dt class="col-sm-4">Eingang</dt>
                    <dd class="col-sm-8">{{ $beschwerde->eingegangen_am->format('d.m.Y H:i') }} · {{ $beschwerde->eingangskanal->label() }}</dd>
                    <dt class="col-sm-4">Frist</dt><dd class="col-sm-8">{{ $beschwerde->frist_bis->format('d.m.Y') }}</dd>
                    <dt class="col-sm-4">Priorität</dt><dd class="col-sm-8">{{ $beschwerde->prioritaet->label() }}</dd>
                    <dt class="col-sm-4">Ort</dt><dd class="col-sm-8">{{ $beschwerde->ort ?? '–' }}</dd>
                    <dt class="col-sm-4">Person</dt>
                    <dd class="col-sm-8">
                        {{ $beschwerde->buerger_name ?? 'anonym' }}
                        @if ($beschwerde->rueckmeldung_erwuenscht) · Rückmeldung an {{ $beschwerde->buerger_email }} @endif
                    </dd>
                </dl>
                <h3 class="h6 mt-3">Beschreibung</h3>
                {{-- nl2br(e(...)): erst maskieren, dann Zeilenumbrüche – {!! !!} gibt ungefiltert aus --}}
                <p class="mb-0">{!! nl2br(e($beschwerde->beschreibung)) !!}</p>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="bg-white border rounded p-4 h-100" aria-labelledby="statuswechsel-titel">
                <h2 id="statuswechsel-titel" class="h5">Status ändern</h2>
                @php
                    // Nur Folgestatus anbieten, die erlaubt sind UND die die Person setzen darf
                    $moeglich = collect($beschwerde->status->folgestatus())
                        ->filter(fn ($s) => auth()->user()->can('statusWechseln', [$beschwerde, $s]))
                        ->mapWithKeys(fn ($s) => [$s->value => $s->label()])
                        ->all();
                @endphp
                @if ($beschwerde->status->istAbgeschlossen())
                    <p class="mb-0">Die Beschwerde ist abgeschlossen ({{ $beschwerde->abgeschlossen_am?->format('d.m.Y') }}).</p>
                @elseif ($moeglich === [])
                    <p class="mb-0">Sie können den Status dieser Beschwerde nicht ändern.</p>
                @else
                    <form method="POST" action="{{ route('beschwerden.status', $beschwerde) }}">
                        @csrf
                        {{-- Nur die erlaubten Folgestatus anbieten --}}
                        <x-form.select name="status" label="Neuer Status" :optionen="$moeglich" required />
                        <x-form.textarea name="bemerkung" label="Bemerkung" rows="3" hilfe="Pflicht bei Ablehnung" />
                        <button type="submit" class="btn btn-primary">Status ändern</button>
                    </form>
                @endif
            </section>
        </div>
    </div>

    <section class="bg-white border rounded p-4 mt-4" aria-labelledby="verlauf">
        <h2 id="verlauf" class="h5">Statusverlauf</h2>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <caption class="visually-hidden">Statusverlauf der Beschwerde</caption>
                <thead>
                    <tr><th scope="col">Zeitpunkt</th><th scope="col">von</th><th scope="col">nach</th><th scope="col">durch</th><th scope="col">Bemerkung</th></tr>
                </thead>
                <tbody>
                    @foreach ($beschwerde->statuswechsel as $wechsel)
                        <tr>
                            <td class="text-nowrap">{{ $wechsel->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $wechsel->von_status?->label() ?? '–' }}</td>
                            <td><x-status-badge :status="$wechsel->nach_status" /></td>
                            <td>{{ $wechsel->user?->name ?? 'System' }}</td>
                            <td>{{ $wechsel->bemerkung }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
