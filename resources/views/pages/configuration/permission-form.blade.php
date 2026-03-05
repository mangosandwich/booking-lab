<x-form.modal title="Form Modal" action="{{ $action ?? null }}" size="md">
    @if ($data->id)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-form.input 
                name="name" 
                label="Permission Name" 
                :value="$data->name" 
            />
        </div>

        <div>
            <x-form.input 
                name="guard_name" 
                label="Guard Name" 
                :value="$data->guard_name" 
            />
        </div>
    </div>
</x-form.modal>