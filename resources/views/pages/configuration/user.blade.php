<x-master-layout>
    @push('css')
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2-bootstrap-5-theme.min.css" />
    @endpush
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/select2.js"></script>
        <script src="{{ asset('') }}assets/js/pages/select2.min.js"></script>
    @endpush
    <div class="py-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-zinc-900">Configuration Users</h1>

            <div class="flex items-center gap-3">
                @can('create configuration/users')
                    <a href="{{ route('configuration.users.create') }}"
                        class="action flex items-center gap-2 px-4 py-2 bg-zinc-900 text-white text-sm font-medium rounded-xl hover:bg-zinc-800 transition">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add User
                    </a>
                @endcan

                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400"></i>

                    <input id="custom-search" type="text" placeholder="Search menu..."
                        class="pl-9 pr-4 py-2 bg-white border border-zinc-200 rounded-xl text-sm
                              focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                              focus:border-zinc-900 w-64">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm">
            {!! $dataTable->table(['class' => 'w-full text-left border-collapse'], true) !!}
        </div>

    </div>


    @push('js')
        {{ $dataTable->scripts() }}

        <script>
            const datatable = "user-table";

            handleAction(datatable, function(res) {
                select2Init()
            });

            handleDelete(datatable);
             handleApprove(datatable);
        </script>
    @endpush
</x-master-layout>
