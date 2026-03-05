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
    'name' => '',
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

<div class="mb-5">

    @if ($label)
        <label for="{{ $id }}" class="block mb-2 text-sm font-medium text-gray-900">
            {{ $label }}
            {!! $required ? '<span class="text-red-500">*</span>' : '' !!}
        </label>
    @endif

    <div class="relative">

        @if ($icon)
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                <i id="preview" class="{{ $value }}"></i>
            </span>
        @endif

        <select
            {{ $attributes->merge([
                'class' =>
                    'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 ' .
                    ($icon ? 'pl-10' : ''),
            ]) }}
            name="{{ $name }}" id="{{ $id }}" @if ($disabled) disabled @endif>

            @if ($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif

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
                    @if (is_array($value)) @selected(in_array($currentOptionValue, $value))
@else
@selected($value == $currentOptionValue) @endif
                    {!! $attributesString !!}>
                    {{ $currentOptionLabel }}
                </option>
            @endforeach

            {{ $slot }}

        </select>

    </div>

</div>
