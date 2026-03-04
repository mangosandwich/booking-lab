<x-master-layout>
    @push('css')
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2-bootstrap-5-theme.min.css" />
    @endpush
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/select2.js"></script>
        <script src="{{ asset('') }}assets/js/pages/select2.min.js"></script>
        <script src="{{ asset('') }}assets/js/pages/dynamic-form.js"></script>
    @endpush

    <h4>{{ $title }}</h4>
    <hr>
    <div class="nav-align-top">
        <ul class="nav nav-tabs overflow-x-auto hideScroll" role="tablist">
            @php
                $sortedFormDefinition = collect($formDefinition)
                    ->sortBy('order')
                    ->filter(fn($field) => $field['visible'] === true)
                    ->values();

                $isEditOrDetail = isset($data) && !empty($data->id);
            @endphp
            @foreach ($sortedFormDefinition as $index => $field)
                <li class="nav-item">
                    <button type="button" class="nav-link {{ $index === 0 ? 'active' : '' }}" role="tab"
                        data-bs-toggle="tab" data-bs-target="#{{ $field['id'] }}" aria-controls="{{ $field['id'] }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                        {{ !$isEditOrDetail && $index !== 0 ? 'disabled' : '' }}>
                        <span class="d-none d-sm-inline-flex align-items-center">
                            {{ $field['label'] }}
                        </span>
                    </button>
                </li>
            @endforeach
        </ul>
        <div class="tab-content">
            @php
                $sortedFormDefinition = collect($formDefinition)
                    ->sortBy('order')
                    ->filter(fn($field) => $field['visible'] === true)
                    ->values();
            @endphp
            @foreach ($sortedFormDefinition as $index => $idx)
                <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" id="{{ $idx['id'] }}"
                    role="tabpanel">
                    <div class="row">
                        <form id="{{ $idx['order'] }}" class="form-tab"
                            action="{{ $idx['endpoint'] . '/' . $idx['id'] }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id ?? '' }}">

                            @php
                                $activeFormId = $idx['id'] ?? null;

                                $subData =
                                    $data?->patientSubData->where('form_id', $activeFormId)->first()->document ?? [];

                            @endphp
                            @foreach ($idx['children'] as $field)
                                @if ($field['type'] == 'heading')
                                    <div class="container">
                                        <h5>{{ $field['label'] }}</h5>
                                        <p class="text-secondary">{{ $field['description'] ?? '' }}</p>
                                        @if (!empty($field['items']))
                                            @php
                                                $count = collect($field['items'])->count();

                                                if ($count % 3 == 0) {
                                                    $colSpan = 3;
                                                } elseif ($count % 2 == 0) {
                                                    $colSpan = 2;
                                                } else {
                                                    $colSpan = 2;
                                                }

                                            @endphp
                                            <div class="{{ 'row row-cols-1 row-cols-md-2 row-cols-xl-' . $colSpan }}">
                                                @foreach ($field['items'] as $item)
                                                    <div class="col">
                                                        <x-form.field :field="$item" :data="$subData" />
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <hr>
                                @else
                                    <div class="container">
                                        <div class="row row-cols-1">
                                            <div class="col">
                                                <x-form.field :field="$field" :data="$subData" />
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                            <button type="submit" class="btn btn-primary mt-3 mb-5 float float-end">Submit
                                Form</button>
                        </form>
                    </div>

                    @php
                        $activeFormId = $idx['id'] ?? null;

                        $subData = $data?->patientSubData->where('form_id', $activeFormId)->first();

                        $documents = $subData->document ?? [];

                        $isMultiple = $idx['is_multiple'] == '1' ? true : false;

                    @endphp
                    @if ($isMultiple && !empty($data->id) && !empty($documents))
                        @if ($subData->form_id == $idx['id'])
                            <div id="basic-table-container-{{ $subData->form_id }}" class="overflow-x-auto">
                                <x-basic-table :documents="$documents" formId="{{ $subData->form_id }}" />
                            </div>
                        @endif
                    @elseif ($isMultiple && empty($documents))
                        <div id="basic-table-container-{{ $idx['id'] }}" class="overflow-x-auto">
                            <x-basic-table :documents="$documents" formId="{{ $idx['id'] }}" />
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @push('js')
        <script>
            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                let formId = $(this).data('form');
                let url = `/patients/forms/${formId}/sub-data/${id}`;

                DynamicForm.handleDeleteSubItem(url, formId);
            });
        </script>
        <script>
            const patientId = @json($data->id ?? '');

            localStorage.setItem("parent_id", patientId);

            document.addEventListener("DOMContentLoaded", function() {
                $(document).ready(function() {
                    DynamicForm.ajaxFormHandler(".form-tab");
                });
            });

            $('.datepicker').datepicker({
                format: "yyyy/mm/dd",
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
