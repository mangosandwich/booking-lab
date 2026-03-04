<x-master-layout>
    @push('css')
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2-bootstrap-5-theme.min.css" />
    @endpush
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/select2.js"></script>
        <script src="{{ asset('') }}assets/js/pages/select2.min.js"></script>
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
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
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
                    <form id="{{ $idx['order'] }}" class="form-tab" action="{{ $idx['endpoint'] . '/' . $idx['id'] }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $data->id ?? '' }}">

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
                                                    <x-form.field :field="$item" :data="$data ?? null" />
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
                                            <x-form.field :field="$field" :data="$data ?? null" />
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    @push('js')
        <script>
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
