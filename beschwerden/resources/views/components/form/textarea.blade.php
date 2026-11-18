{{-- → Handbuch 11.2 „Komponenten“ --}}
@props(['name', 'label', 'value' => null, 'hilfe' => null, 'required' => false, 'rows' => 5])

@php
    $id = $attributes->get('id', $name);
    $fehler = $errors->first($name);
    $beschreibung = trim(($hilfe ? "{$id}-hilfe " : '').($fehler ? "{$id}-fehler" : ''));
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}@if ($required) <span aria-hidden="true">*</span>@endif
    </label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
              @if ($required) required aria-required="true" @endif
              @if ($fehler) aria-invalid="true" @endif
              @if ($beschreibung) aria-describedby="{{ $beschreibung }}" @endif
              {{ $attributes->except('id')->class(['form-control', 'is-invalid' => $fehler]) }}>{{ old($name, $value) }}</textarea>
    @if ($hilfe)
        <div id="{{ $id }}-hilfe" class="form-text">{{ $hilfe }}</div>
    @endif
    @if ($fehler)
        <div id="{{ $id }}-fehler" class="invalid-feedback">{{ $fehler }}</div>
    @endif
</div>
