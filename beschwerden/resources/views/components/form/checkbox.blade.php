{{-- → Handbuch 11.2 „Komponenten“ --}}
@props(['name', 'label', 'checked' => false])

@php $id = $attributes->get('id', $name); @endphp

<div class="form-check mb-3">
    <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1"
           @checked(old($name, $checked))
           {{ $attributes->except('id')->class(['form-check-input', 'is-invalid' => $errors->has($name)]) }}>
    <label for="{{ $id }}" class="form-check-label">{{ $label }}</label>
</div>
