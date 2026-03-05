<x-form.modal title="Form Modal" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <x-form.input name="name" label="Menu Name" :value="$data->name" />
        </div>

        <div>
            <x-form.input name="username" label="Username" :value="$data->username" />
        </div>

        <div>
            <x-form.input name="email" label="Email" :value="$data->email" />
        </div>

        <div>
            <label for="roles" class="block mb-2 text-sm font-medium text-gray-900">
                Roles
            </label>

            <select id="roles" name="roles[]" multiple
                class="select2 w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                @foreach ($roles as $item)
                    <option value="{{ $item }}"
                        @selected(in_array($item, $data->roles->pluck('name')->toArray()))>
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </div>

        @if (request()->routeIs('configuration.users.create'))

            <div>
                <x-form.input type="password" name="password" label="Password" />
            </div>

            <div>
                <x-form.input type="password" name="password_confirmation" label="Confirm Password" />
            </div>

        @endif

    </div>
</x-form.modal>