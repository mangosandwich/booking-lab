@props(['value' => '', 'name' => '', 'label' => null, 'id' => '', 'checked' => false])

<div class="form-check">
    <input class="form-check-input" type="checkbox" name="{{ $name }}" value="{{ $value }}"
        id="{{ $id }}" {{ is_array(old($name)) && in_array($value, old($name)) ? 'checked' : '' }}>
    <label class="form-check-label" for="{{ $id }}">
        {{ $label }}
    </label>
</div>
