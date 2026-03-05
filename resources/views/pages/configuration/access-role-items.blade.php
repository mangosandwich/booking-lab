@foreach ($menus as $mm)
<tr class="border-b">
    <td class="py-3 text-sm font-medium text-gray-800">
        {{ $mm->name }}
    </td>

    <td class="py-3">
        <div class="flex flex-wrap gap-4">
            @foreach ($mm->permissions as $permission)

                <label class="inline-flex items-center cursor-pointer">
                    <input
                        type="checkbox"
                        id="permission-{{ $mm->id . '-' . $permission->id }}"
                        value="{{ $permission->name }}"
                        name="permissions[]"
                        class="sr-only peer"
                        @checked($data->hasPermissionTo($permission->name))
                    >

                    <div class="relative w-9 h-5 bg-gray-200 rounded-full peer 
                        peer-checked:bg-blue-600
                        after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                        after:bg-white after:border after:rounded-full after:h-4 after:w-4
                        after:transition-all
                        peer-checked:after:translate-x-full">
                    </div>

                    <span class="ml-2 text-sm text-gray-700">
                        {{ explode(' ', $permission->name)[0] }}
                    </span>
                </label>

            @endforeach
        </div>
    </td>
</tr>


@foreach ($mm->subMenus as $sm)

<tr class="border-b bg-gray-50">
    <td class="py-3 pl-8">
        <x-form.checkbox
            id="parent{{ $mm->id . $sm->id }}"
            label="{{ $sm->name }}"
            name="role_id"
            class="parent"
        />
    </td>

    <td class="py-3">
        <div class="flex flex-wrap gap-4">

            @foreach ($sm->permissions as $permission)

                <label class="inline-flex items-center cursor-pointer">
                    <input
                        class="sr-only peer child"
                        type="checkbox"
                        id="permission-{{ $sm->id . '-' . $permission->id }}"
                        value="{{ $permission->name }}"
                        name="permissions[]"
                        @checked($data->hasPermissionTo($permission->name))
                    >

                    <div class="relative w-9 h-5 bg-gray-200 rounded-full peer
                        peer-checked:bg-blue-600
                        after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                        after:bg-white after:border after:rounded-full after:h-4 after:w-4
                        after:transition-all
                        peer-checked:after:translate-x-full">
                    </div>

                    <span class="ml-2 text-sm text-gray-700">
                        {{ explode(' ', $permission->name)[0] }}
                    </span>
                </label>

            @endforeach

        </div>
    </td>
</tr>

@endforeach
@endforeach