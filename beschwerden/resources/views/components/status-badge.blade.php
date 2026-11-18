{{-- <x-status-badge :status="$beschwerde->status" />
     → Handbuch 11.2 „Komponenten“ --}}
@props(['status'])

<span {{ $attributes->class(['badge', 'text-bg-'.$status->farbe()]) }}>{{ $status->label() }}</span>
