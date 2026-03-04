@props(['name', 'label', 'value' => '', 'options', 'inline' => false, 'required' => false, 'disabled' => false])
<div class="form-group">
    <label for="radioInput" class="form-label">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    <ul class="list-unstyled mb-0 mt-3">
        @foreach ($options as $key => $optionValue)
            <li class="{{ $inline ? 'd-inline-block ' : '' }}me-2 mb-1">
                <div class="form-check form-check-inline">
                    <input
                        {{ $attributes->merge([
                            'class' => 'form-check-input',
                        ]) }}
                        type="radio" name="{{ $name }}" id="{{ $optionValue . $key }}" value="{{ $optionValue }}"
                        {{ $value == $optionValue ? 'checked' : '' }}
                        @if ($disabled) disabled @endif />
                    <label class="form-check-label" for="{{ $optionValue . $key }}">{{ $key }}</label>
                </div>
            </li>
        @endforeach
    </ul>
</div>
