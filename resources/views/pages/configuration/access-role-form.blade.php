<x-form.modal title="Form Modal" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif
    <div class="row">
        <div class="col-12">
            <h5>Role: {{ $data->name }}</h5>
            <div class="mb-3 mt-3">
                <x-form.select class="copy-role" label="Copy from role" placeholder="Choose Role" :options="$roles" />
                <x-form.input name="search" class="search" label="Search Menu" placeholder="Search.." />
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="menu-permissions">
                    @include('pages.configuration.access-role-items')
                </tbody>
            </table>
        </div>
    </div>
</x-form.modal>
