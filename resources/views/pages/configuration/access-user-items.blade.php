@foreach ($menus as $mm)
<tr class="border-b">
    <td class="px-4 py-3 font-medium text-gray-800">
        {{ $mm->name }}
    </td>

    <td class="px-4 py-3">
        <div class="flex flex-wrap gap-4">
            @foreach ($mm->permissions as $permission)
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    
                    <input 
                        type="checkbox"
                        id="permission-{{ $mm->id . '-' . $permission->id }}"
                        value="{{ $permission->name }}"
                        name="permissions[]"
                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        @checked($data->hasDirectPermission($permission->name))
                    >

                    <span class="text-sm text-gray-700">
                        {{ explode(' ', $permission->name)[0] }}
                    </span>

                </label>
            @endforeach
        </div>
    </td>
</tr>

@foreach ($mm->subMenus as $sm)
<tr class="border-b bg-gray-50">
    <td class="px-4 py-3 pl-10">
        <x-form.checkbox 
            id="parent{{ $mm->id . $sm->id }}"
            label="{{ $sm->name }}"
            name="user_id"
            class="parent"
        />
    </td>

    <td class="px-4 py-3">
        <div class="flex flex-wrap gap-4">
            @foreach ($sm->permissions as $permission)
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    
                    <input 
                        type="checkbox"
                        class="child w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                        id="permission-{{ $sm->id . '-' . $permission->id }}"
                        value="{{ $permission->name }}"
                        name="permissions[]"
                        @checked($data->hasDirectPermission($permission->name))
                    >

                    <span class="text-sm text-gray-700">
                        {{ explode(' ', $permission->name)[0] }}
                    </span>

                </label>
            @endforeach
        </div>
    </td>
</tr>
@endforeach
@endforeach