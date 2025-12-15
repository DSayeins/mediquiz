@props([
    'type' => 'text',
    'label' => '',
    'id' => '',
    'name' => '',
    'value' => ''
])

<div>
    <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" class="form-control @error($name) is-invalid
    @enderror" value="{{ $value }}">
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>