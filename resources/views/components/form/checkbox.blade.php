@props([
    'value' => '',
    'name' => '',
    'label' => null,
    'id' => $name,
    'checked' => false,
    'disabled' => false
])

<div class="flex items-center mb-2">
    <input
        type="checkbox"
        name="{{ $name }}"
        id="{{ $id }}"
        value="{{ $value }}"
        {{ $attributes->merge([
            'class' => 'w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2'
        ]) }}
        @checked($checked || (is_array(old($name)) && in_array($value, old($name))))
        @disabled($disabled)
    >

    @if ($label)
        <label for="{{ $id }}" class="ml-2 text-sm font-medium text-gray-900">
            {{ $label }}
        </label>
    @endif
</div>