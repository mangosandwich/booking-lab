<x-form.modal title="Form Modal" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif
    <div class="row">
        <div class="col-md-6">
            <x-form.input name="name" label="Menu Name" value="{{ $data->name }}" />
        </div>
        <div class="col-md-6">
            <x-form.input name="username" label="Username" value="{{ $data->username }}" />
        </div>
        <div class="col-md-6">
            <x-form.input name="email" label="Email" value="{{ $data->email }}" />
        </div>
        <div class="col-md-6">
            {{-- <x-form.select name="roles" label="Role" :options="$roles" :selected="$data->roles" /> --}}
            <label for="roles" class="form-label">Roles</label>
            <select id="roles" class="select2 form-select" name="roles[]" multiple>
                @foreach ($roles as $item)
                    <option value="{{ $item }}" @selected(in_array($item, $data->roles->pluck('name')->toArray()))>
                        {{ $item }}
                    </option>
                @endforeach

            </select>
        </div>
        @if (request()->routeIs('configuration.users.create'))
            <div class="col-md-6">
                <x-form.input type="password" name="password" label="Password" value="{{ $data->password }}" />
            </div>
            <div class="col-md-6">
                <x-form.input type="password" name="password_confirmation" label="Confirm Password" value="" />
            </div>
        @endif

    </div>
</x-form.modal>
