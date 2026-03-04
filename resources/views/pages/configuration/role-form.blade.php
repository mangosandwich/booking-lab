<x-form.modal title="Form Modal" action="{{ $action ?? null }}" size="md">
    @if ($data->id)
        @method('PUT')
    @endif
    <div class="row">
        <div class="col-md-6">
            <x-form.input name="name" label="Menu Name" value="{{ $data->name }}" />
        </div>
        <div class="col-md-6">
            <x-form.input name="guard_name" label="Guard Name" value="{{ $data->guard_name }}" />
        </div>
    </div>
</x-form.modal>
