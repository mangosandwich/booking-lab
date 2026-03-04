<x-master-layout>
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/dynamic-form.js"></script>
    @endpush
    <div class="row d-flex justify-content-start">
        <div class="col order-md-2 order-first">
            <nav aria-label="breadcrumb" class="float-start float-lg-start">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">Home</a>
                    </li>
                    <li class="breadcrumb-item active">{{ $title }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Basic Bootstrap Table -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title">{{ $title }}</h5>
                <div class="d-flex gap-2">
                    @can('create form-config')
                        <a href="{{ route('form-config.create') }}" class="btn btn-sm btn-primary"><span
                                class="bx bx-plus"></span> Add
                            Form</a>
                    @endcan
                </div>
            </div>
            <p class="card-subtitle text-muted">Manage your form configuration here</p>
            <hr>
            {!! $dataTable->table() !!}
        </div>
    </div>

    @push('js')
        {{ $dataTable->scripts() }}

        <script>
            const datatable = "dynamicform-table";

            handleAction(datatable);
            handleDelete(datatable);
        </script>
    @endpush
</x-master-layout>
