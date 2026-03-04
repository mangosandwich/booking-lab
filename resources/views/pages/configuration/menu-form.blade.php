<x-form.modal title="Form Modal" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif
    <div class="row">
        <div class="col-md-6">
            <x-form.input name="name" label="Menu Name" value="{{ $data->name }}" />
            <x-form.input name="category" label="Category" value="{{ $data->category }}" />
            <x-form.input name="orders" label="Orders" value="{{ $data->orders }}" />
            <div id="main_menu_wrapper" class="form-group {{ $data->main_menu_id ? '' : 'd-none' }}">
                <x-form.select name="main_menu" label="Main Menu" :options="$mainMenus" value="{{ $data->main_menu_id }}"
                    placeholder="Select Main Menu" />
            </div>

        </div>
        <div class="col-md-6">
            <x-form.input name="url" label="Url" value="{{ $data->url }}" />
            {{-- <x-form.input name="icon" label="Icon" value="{{ $data->icon }}" /> --}}
            <x-form.select name="icon" label="Icon Menu" :options="$icons" value="{{ $data->icon }}"
                placeholder="Select Icon Menu" onchange="showIconPreview(this.value)" icon={{ true }} />
            <x-form.radio name="level_menu" label="Level Menu" :options="['Main Menu' => 'main_menu', 'Sub Menu' => 'sub_menu']"
                value="{{ $data->main_menu_id ? 'sub_menu' : 'main_menu' }}" inline=true />
        </div>
        @if (!$data->id)
            <div class="col-md-12">
                <div class="form-group">
                    <label for="checkboxInput">Permissions</label>
                    <ul class="list-unstyled mb-0 mt-2">
                        @foreach (['create', 'read', 'update', 'delete'] as $item)
                            <x-form.checkbox name="permissions[]" id="{{ $item }}_permissions"
                                value="{{ $item }}" label="{{ $item }}" />
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</x-form.modal>
