<x-form.modal title="{{ $title }}" action="{{ $action ?? null }}" size="xl">

    <input type="hidden" name="form_id" value="{{ $formId ?? '' }}">
    <input type="hidden" name="id" value="{{ $data['id'] ?? '' }}">

    <div class="row">
        <div class="col-md-6">
            @php
                $options = ['heading' => 'heading'];
            @endphp
            <x-form.select class="form-select" name="type" label="Type" :options="$options"
                value="{{ old('module', $data['type'] ?? '') }}" placeholder="-- Select type of Field --"
                :required="$action" :readonly="!$action" />
        </div>
        <div class="col-md-6">
            <x-form.input name="label" label="Label" type="text" value="{{ old('label', $data['label'] ?? '') }}"
                :readonly="!$action" />
        </div>
        <div class="col-md-2">
            @php
                $options = ['Active' => 1, 'Inactive' => 0];
            @endphp
            <x-form.radio name="visible" label="Visibility" :options="$options" inline=true
                value="{{ old('visible', $data['visible'] == true ? 1 : 0) }}" :required="$action" />
        </div>
        <div class="col-md-2">
            @php
                $options = ['Multiple' => 1, 'Single' => 0];
            @endphp
            <x-form.radio name="is_multiple" label="Is Multiple ?" :options="$options" inline=true
                value="{{ old('is_multiple', $data['is_multiple'] == true ? 1 : 0) }}" :required="$action" />
        </div>
        <div class="col-md-4">
            <x-form.input name="order" label="Order" type="number" value="{{ old('order', $data['order'] ?? '') }}"
                :readonly="!$action" :required="$action" />
        </div>
        <div class="col-md-4">
            <x-form.input name="endpoint" label="Endpoint" type="text"
                value="{{ old('endpoint', $data['endpoint'] ?? '') }}" :readonly="!$action" :required="$action" />
        </div>
    </div>
</x-form.modal>
