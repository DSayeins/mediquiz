@props(['target' => '', 'label' => ''])

<button type="button" data-bs-toggle="modal" data-bs-target="#{{ $target }}" {{ $attributes->merge([
    'class' => ""
]) }}>
    {{ $label }}
</button>