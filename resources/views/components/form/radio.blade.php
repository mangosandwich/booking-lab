@props(['name', 'label', 'value' => '', 'options', 'inline' => false, 'required' => false, 'disabled' => false])

<div class="mb-5">

    @if ($label)
        <label class="block mb-2 text-sm font-medium text-gray-900">
            {{ $label }}
            {!! $required ? '<span class="text-red-500">*</span>' : '' !!}
        </label>
    @endif

    <div class="{{ $inline ? 'flex flex-wrap gap-4 mt-2' : 'space-y-2 mt-2' }}">

        @foreach ($options as $key => $optionValue)
            <label class="flex items-center gap-2 cursor-pointer">

                <input
                    {{ $attributes->merge([
                        'class' => 'w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500',
                    ]) }}
                    type="radio" name="{{ $name }}" id="{{ $optionValue . $key }}" value="{{ $optionValue }}"
                    {{ $value == $optionValue ? 'checked' : '' }} @if ($disabled) disabled @endif />

                <span class="text-sm text-gray-900">
                    {{ $key }}
                </span>

            </label>
        @endforeach

    </div>

</div>
