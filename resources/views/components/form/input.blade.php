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
    <label for="{{ $id }}" class="block mb-2 text-sm font-medium text-gray-900">
        {{ $label }}
        {!! $required ? '<span class="text-red-500">*</span>' : '' !!}
    </label>

    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}"
        {{ $attributes->merge([
            'class' =>
                'border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-500 focus:border-gray-500 block w-full p-2.5  disabled:bg-gray-100 disabled:text-gray-500 disabled:cursor-not-allowed',
        ]) }}
        @if ($disabled) disabled @endif @if ($readonly) readonly @endif
        @if ($placeholder) placeholder="{{ $placeholder }}"
        @else
            placeholder="Enter {{ Str::lower($label) }}" @endif />

    @if ($description)
        <p class="mt-1 text-sm text-gray-500">
            {{ $description }}
        </p>
    @endif
</div>
