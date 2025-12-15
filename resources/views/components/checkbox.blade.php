@props([
    'name' => '',
    'id' => '',
    'label' => '',
    'value' => ''
])

<div class="form-check">
    <input type="checkbox" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}" class="form-check-input">
    <label for="{{ $id }}" class="form-check-label">{{ $label }}</label>
</div>