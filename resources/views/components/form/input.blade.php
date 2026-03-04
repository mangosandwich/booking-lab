@props([
    'name',
    'label',
    'value' => '',
    'placeholder' => '',
    'id' => $name,
    'type' => 'text',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'description' => '',
])
<div class="mb-5">
    <label for="{{ $id }}" class="form-label">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    <input type="{{ $type }}" {{ $attributes->merge([
        'class' => 'form-control',
    ]) }}
        id="{{ $id }}" name="{{ $name }}" value="{{ $value }}"
        @if ($disabled) disabled @endif @if ($readonly) readonly @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" 
        @else placeholder="Enter {{ Str::lower($label) }}" @endif />

    @if ($description)
        <small class="text-muted">{{ $description }}</small>
    @endif
</div>
