@props([
    'name',
    'label',
    'value' => '',
    'id' => $name,
    'type' => 'text',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
])
<div class="form-group mb-5">
    <label for="{{ $id }}" class="form-label">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    <textarea name="{{ $name }}" id="{{ $id }}"
        {{ $attributes->merge([
            'class' => 'form-control',
        ]) }} value="{{ $value }}"
        placeholder="Enter {{ Str::lower($label) }}" @if ($disabled) disabled @endif
        @if ($readonly) readonly @endif>{{ $value }}</textarea>
</div>
