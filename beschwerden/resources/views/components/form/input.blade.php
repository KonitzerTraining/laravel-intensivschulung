{{-- Anonyme Blade-Komponente: <x-form.input name="betreff" label="Betreff" required />
     Barrierefrei: label for=…, aria-invalid und aria-describedby verknüpfen Feld, Hilfe und Fehler.
     → Handbuch 11.2 „Komponenten“ und 14.2 „Semantik, Labels und Tastatur“ --}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'hilfe' => null,
    'required' => false,
])

@php
    $id = $attributes->get('id', $name);
    $fehler = $errors->first($name);
    $beschreibung = trim(($hilfe ? "{$id}-hilfe " : '').($fehler ? "{$id}-fehler" : ''));
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}@if ($required) <span aria-hidden="true">*</span>@endif
    </label>
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}"
           value="{{ old($name, $value) }}"
           @if ($required) required aria-required="true" @endif
           @if ($fehler) aria-invalid="true" @endif
           @if ($beschreibung) aria-describedby="{{ $beschreibung }}" @endif
           {{ $attributes->except('id')->class(['form-control', 'is-invalid' => $fehler]) }}>
    @if ($hilfe)
        <div id="{{ $id }}-hilfe" class="form-text">{{ $hilfe }}</div>
    @endif
    @if ($fehler)
        <div id="{{ $id }}-fehler" class="invalid-feedback">{{ $fehler }}</div>
    @endif
</div>
