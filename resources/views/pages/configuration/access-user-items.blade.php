@foreach ($menus as $mm)
    <tr>
        <td>{{ $mm->name }}</td>
        <td>
            @foreach ($mm->permissions as $permission)
                <div class="form-check form-switch form-check-inline">
                    <input class="form-check-input" type="checkbox" id="permission-{{ $mm->id . '-' . $permission->id }}"
                        value="{{ $permission->name }}" @checked($data->hasDirectPermission($permission->name)) name="permissions[]" />
                    <label class="form-check-label"
                        for="permission-{{ $mm->id . '-' . $permission->id }}">{{ explode(' ', $permission->name)[0] }}</label>
                </div>
            @endforeach
        </td>
    </tr>
    @foreach ($mm->subMenus as $sm)
        <tr>
            <td>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<x-form.checkbox id="parent{{ $mm->id . $sm->id }}"
                    label="{{ $sm->name }}" class="parent" />
            </td>
            <td>
                @foreach ($sm->permissions as $permission)
                    <div class="form-check form-switch form-check-inline">
                        <input class="form-check-input child" type="checkbox"
                            id="permission-{{ $sm->id . '-' . $permission->id }}" value="{{ $permission->name }}"
                            @checked($data->hasDirectPermission($permission->name)) name="permissions[]" />
                        <label class="form-check-label"
                            for="permission-{{ $sm->id . '-' . $permission->id }}">{{ explode(' ', $permission->name)[0] }}</label>
                    </div>
                @endforeach
            </td>
        </tr>
    @endforeach
@endforeach
