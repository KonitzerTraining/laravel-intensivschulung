{{-- Auswahlliste; $optionen = ['wert' => 'Text'] oder gruppiert ['Gruppe' => ['wert' => 'Text']]
     → Handbuch 12.4 „Auswahllisten und Master-Detail“ --}}
@props(['name', 'label', 'optionen' => [], 'value' => null, 'leer' => 'Bitte wählen …', 'required' => false, 'hilfe' => null])

@php
    $id = $attributes->get('id', $name);
    $fehler = $errors->first($name);
    // old() liefert nach einem Validierungsfehler die zuletzt gewählte Option
    $gewaehlt = (string) old($name, $value instanceof \BackedEnum ? $value->value : $value);
    $beschreibung = trim(($hilfe ? "{$id}-hilfe " : '').($fehler ? "{$id}-fehler" : ''));
@endphp

<div class="mb-3">
    <label for="{{ $id }}" class="form-label">
        {{ $label }}@if ($required) <span aria-hidden="true">*</span>@endif
    </label>
    <select id="{{ $id }}" name="{{ $name }}"
            @if ($required) required aria-required="true" @endif
            @if ($fehler) aria-invalid="true" @endif
            @if ($beschreibung) aria-describedby="{{ $beschreibung }}" @endif
            {{ $attributes->except('id')->class(['form-select', 'is-invalid' => $fehler]) }}>
        @if ($leer !== false)
            <option value="">{{ $leer }}</option>
        @endif
        @foreach ($optionen as $wert => $text)
            @if (is_array($text))
                <optgroup label="{{ $wert }}">
                    @foreach ($text as $unterWert => $unterText)
                        <option value="{{ $unterWert }}" @selected($gewaehlt === (string) $unterWert)>{{ $unterText }}</option>
                    @endforeach
                </optgroup>
            @else
                <option value="{{ $wert }}" @selected($gewaehlt === (string) $wert)>{{ $text }}</option>
            @endif
        @endforeach
    </select>
    @if ($hilfe)
        <div id="{{ $id }}-hilfe" class="form-text">{{ $hilfe }}</div>
    @endif
    @if ($fehler)
        <div id="{{ $id }}-fehler" class="invalid-feedback">{{ $fehler }}</div>
    @endif
</div>
