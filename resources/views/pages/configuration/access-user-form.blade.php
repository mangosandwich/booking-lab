<x-form.modal title="Form Modal" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif

    <div class="w-full">

        <h5 class="text-lg font-semibold text-gray-800">
            User: {{ $data->name }}
        </h5>

        <div class="mt-4 space-y-4">
            <x-form.select 
                class="copy"
                name="user_id"
                label="Copy from user"
                placeholder="Choose User"
                :options="$users" 
            />

            <x-form.input 
                name="search"
                class="search"
                label="Search Menu"
                placeholder="Search.." 
            />
        </div>

        <div class="mt-6 overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Menu</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="menu-permissions" class="divide-y">
                    @include('pages.configuration.access-user-items')
                </tbody>
            </table>
        </div>

    </div>
</x-form.modal>