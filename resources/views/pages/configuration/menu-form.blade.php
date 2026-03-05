<x-form.modal title="Form Modal" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- LEFT -->
        <div class="space-y-4">
            <x-form.input name="name" label="Menu Name" value="{{ $data->name }}" />
            <x-form.input name="category" label="Category" value="{{ $data->category }}" />
            <x-form.input name="orders" label="Orders" value="{{ $data->orders }}" />

            <div id="main_menu_wrapper" class="{{ $data->main_menu_id ? '' : 'hidden' }}">
                <x-form.select
                    name="main_menu"
                    label="Main Menu"
                    :options="$mainMenus"
                    :value="$data->main_menu_id"
                    placeholder="Select Main Menu"
                />
            </div>
        </div>

        <!-- RIGHT -->
        <div class="space-y-4">
            <x-form.input name="url" label="Url" value="{{ $data->url }}" />

            <x-form.select
                name="icon"
                label="Icon Menu"
                :options="$icons"
                :value="$data->icon"
                placeholder="Select Icon Menu"
                onchange="showIconPreview(this.value)"
                icon="{{ true }}"
            />

            <x-form.radio
                name="level_menu"
                label="Level Menu"
                :options="['Main Menu' => 'main_menu', 'Sub Menu' => 'sub_menu']"
                value="{{ $data->main_menu_id ? 'sub_menu' : 'main_menu' }}"
                inline="true"
            />
        </div>

        @if (!$data->id)
        <div class="md:col-span-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Permissions
                </label>

                <div class="flex flex-wrap gap-4 mt-3">
                    @foreach (['create', 'read', 'update', 'delete'] as $item)
                        <x-form.checkbox
                            name="permissions[]"
                            id="{{ $item }}_permissions"
                            value="{{ $item }}"
                            label="{{ ucfirst($item) }}"
                        />
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</x-form.modal>