<x-master-layout>
    @push('css')
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2-bootstrap-5-theme.min.css" />
    @endpush
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/select2.js"></script>
        <script src="{{ asset('') }}assets/js/pages/select2.min.js"></script>
        <script src="{{ asset('') }}assets/js/pages/dynamic-form.js"></script>
        <script src="{{ asset('') }}assets/js/pages/form-config.js"></script>
    @endpush

    <div class="row d-flex justify-content-start">
        <div class="col order-md-2 order-first">
            <nav aria-label="breadcrumb" class="float-start float-lg-start">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">Home</a>
                    </li>
                    <li class="breadcrumb-item">{{ $title }}</li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title">{{ $title }}</h5>
                <div class="d-flex gap-2">
                </div>
            </div>
            <p class="card-subtitle text-muted">Create your form configuration here</p>
            <hr>
            <x-config.basic-form :data="$data" :formDefinition="$data->form_definition" :action="$action" />
        </div>
    </div>

    @push('js')
        <script>
            handleAction();
            window.routes = {
                updateFormConfig: "{{ route('form-config.editFormConfig', ['formId' => ':formId', 'configId' => ':configId']) }}",
                createFormConfigItem: "{{ route('form-config.createFormConfigItem', ['formId' => ':formId', 'configId' => ':configId']) }}",
            };
        </script>
        <script>
            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                let formId = $(this).data('form');
                let url = `/form-config/forms/${formId}/sub-data/${id}`;

                handleDeleteConfig(url, formId)
            });

            const parentId = @json($data->id ?? '');
            localStorage.setItem("parent_id", parentId);

            $(document).ready(function() {
                if (parentId) {
                    loadFormConfigDetail(parentId);
                }
            });

            document.addEventListener("DOMContentLoaded", function() {
                $(document).ready(function() {
                    DynamicForm.ajaxFormHandler(".form-tab");
                });
            });

            $('.datepicker').datepicker({
                format: "yyyy-mm-dd",
                autoclose: true,
                todayHighlight: true,
                orientation: "auto"
            });
        </script>
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.select2').select2({
                    placeholder: $(this).data('placeholder'),
                    allowClear: true,
                    theme: 'bootstrap-5',
                    dropdownPosition: "above",
                    width: "100%",
                });

                $('select[data-depends-on]').each(function() {
                    // Logika AJAX untuk cascading dropdowns
                });
            });
        </script>
    @endpush
</x-master-layout>
