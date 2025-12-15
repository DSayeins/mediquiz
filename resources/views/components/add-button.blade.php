@props([
    'href' => ''
])

<a href="{{ $href }}" {{ $attributes->merge([
    'class' => "btn btn-primary btn-sm"
]) }}>Ajouter +</a>