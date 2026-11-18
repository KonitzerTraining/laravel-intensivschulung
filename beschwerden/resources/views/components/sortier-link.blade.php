{{-- Spaltenkopf zum Sortieren; aria-sort sagt Screenreadern, wie gerade sortiert ist
     → Handbuch 13.4 „Sortierung“ und 14.2 „Semantik, Labels und Tastatur“ --}}
@props(['spalte', 'sortierung', 'richtung'])

@php
    $aktiv = $sortierung === $spalte;
    $neueRichtung = $aktiv && $richtung === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $spalte, 'richtung' => $neueRichtung, 'page' => null]);
@endphp

<th scope="col" @if ($aktiv) aria-sort="{{ $richtung === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a href="{{ $url }}" class="link-dark text-decoration-none">
        {{ $slot }}
        @if ($aktiv)
            <span aria-hidden="true">{{ $richtung === 'asc' ? '▲' : '▼' }}</span>
        @endif
    </a>
</th>
