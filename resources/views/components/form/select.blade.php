@props([
    'label' => null,
    'id' => 'select_' . rand(),
    'value' => '',
    'placeholder' => $label,
    'options' => [],
    'icon' => false,
    'optionValue' => 'id',
    'optionLabel' => 'name',
    'dataAttributes' => [],
    'required' => false,
    'disabled' => false,
    'name',
])

@php
    if (!function_exists('parseTemplate')) {
        function parseTemplate($template, $option)
        {
            if (!is_string($template) || !str_contains($template, '{')) {
                return data_get($option, $template);
            }

            return preg_replace_callback(
                '/{(\w+)}/',
                function ($matches) use ($option) {
                    $field = $matches[1];
                    return data_get($option, $field);
                },
                $template,
            );
        }
    }
@endphp

@if ($label)
    <label for="{{ $id }}" class="form-label">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
@endif

<div class="mb-3">
    @if ($icon)
        <div class="input-group-text pt-0">
            <i id="preview" class="{{ $value }}"></i>
        </div>
    @endif

    <select {{ $attributes->merge([
        'class' => 'form-select',
    ]) }} name="{{ $name }}"
        id="{{ $id }}" @if ($disabled) disabled @endif>
        {{-- @if (!$attributes->get('data-tags'))
            <option selected value="">{{ $placeholder }}</option>
        @endif --}}

        @foreach ($options as $key => $option)
            @php

                $currentOptionValue = is_scalar($option) ? $option : parseTemplate($optionValue, $option);
                $currentOptionLabel = is_scalar($option) ? $option : parseTemplate($optionLabel, $option);

                $attributesString = '';
                if (!empty($dataAttributes)) {
                    foreach ($dataAttributes as $attrName => $sourceTemplate) {
                        $attrValue = is_scalar($option) ? '' : parseTemplate($sourceTemplate, $option);
                        $attributesString .= ' data-' . e($attrName) . '="' . e($attrValue) . '"';
                    }
                }
            @endphp

            <option value="{{ $currentOptionValue }}"
                @if (is_array($value)) @selected(in_array($currentOptionValue, $value)) @else @selected($value == $currentOptionValue) @endif
                {!! $attributesString !!}>
                {{ $currentOptionLabel }}
            </option>
        @endforeach

        {{ $slot }}
    </select>
</div>
