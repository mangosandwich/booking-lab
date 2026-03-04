@props([
    'name' => 'validation_rule',
    'value' => '', // default kosong
])

@php
    // pecah rule string jadi array, misal "required|number|max:1"
    $rules = $value ? explode('|', $value) : [];

    $requirementValue = collect($rules)->first(fn($r) => in_array($r, ['required', 'nullable']));
    $dataTypeValue = collect($rules)->first(fn($r) => in_array($r, ['string', 'number', 'email', 'date']));
    $minValue = collect($rules)->first(fn($r) => str_starts_with($r, 'min:'));
    $maxValue = collect($rules)->first(fn($r) => str_starts_with($r, 'max:'));

    $minValue = $minValue ? str_replace('min:', '', $minValue) : '';
    $maxValue = $maxValue ? str_replace('max:', '', $maxValue) : '';
@endphp

<div id="validation-builder-{{ $name }}" class="mb-3">
    <label class="form-label">Validation Rule</label>

    <div class="input-group flex-wrap">
        <!-- Step 1: Requirement -->
        <select class="form-select w-auto" id="requirement-{{ $name }}">
            <option value="">Requirement</option>
            <option value="required" {{ $requirementValue == 'required' ? 'selected' : '' }}>Required</option>
            <option value="nullable" {{ $requirementValue == 'nullable' ? 'selected' : '' }}>Nullable</option>
        </select>

        <!-- Step 2: Data Type -->
        <select class="form-select w-auto" id="datatype-{{ $name }}">
            <option value="">Data Type</option>
            <option value="string" {{ $dataTypeValue == 'string' ? 'selected' : '' }}>String</option>
            <option value="number" {{ $dataTypeValue == 'number' ? 'selected' : '' }}>Number</option>
            <option value="email" {{ $dataTypeValue == 'email' ? 'selected' : '' }}>Email</option>
            <option value="date" {{ $dataTypeValue == 'date' ? 'selected' : '' }}>Date</option>
            <option value="boolean" {{ $dataTypeValue == 'boolean' ? 'selected' : '' }}>Boolean</option>
        </select>

        <!-- Step 3: Min -->
        <input type="number" class="form-control w-auto" id="min-{{ $name }}" placeholder="min"
            value="{{ $minValue }}">

        <!-- Step 4: Max -->
        <input type="number" class="form-control w-auto" id="max-{{ $name }}" placeholder="max"
            value="{{ $maxValue }}">
    </div>

    <!-- Hidden input untuk dikirim ke server -->
    <input type="hidden" name="{{ $name }}" id="final-{{ $name }}" value="{{ $value }}">
</div>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const requirement = document.getElementById("requirement-{{ $name }}");
            const datatype = document.getElementById("datatype-{{ $name }}");
            const minInput = document.getElementById("min-{{ $name }}");
            const maxInput = document.getElementById("max-{{ $name }}");
            const preview = document.getElementById("preview-{{ $name }}");
            const final = document.getElementById("final-{{ $name }}");

            function buildRule() {
                let rules = [];

                if (requirement.value) rules.push(requirement.value);
                if (datatype.value) rules.push(datatype.value);
                if (minInput.value) rules.push("min:" + minInput.value);
                if (maxInput.value) rules.push("max:" + maxInput.value);

                const ruleString = rules.join("|");
                preview.value = ruleString;
                final.value = ruleString;
            }

            [requirement, datatype, minInput, maxInput].forEach(el => {
                el.addEventListener("input", buildRule);
            });
        });
    </script>
@endpush
