@props(['field', 'data'])

@php
    $value = $data[$field['name']] ?? old($field['name']);
@endphp

@switch($field['type'])
    @case('richtext')
        <x-form.richtext name="{{ $field['name'] }}" label="{{ $field['label'] }}" value="{{ $value ?? $field['placeholder'] }}"
            required="{{ $field['is_required'] }}" />
    @break

    {{-- Input text, number, date --}}
    @case('email')
    @case('text')

    @case('number')
        <x-form.input type="{{ $field['type'] }}" value="{{ $value }}" name="{{ $field['name'] }}"
            label="{{ $field['label'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" required="{{ $field['is_required'] }}" />
    @break

    @case('date')
        <x-form.input type="text" class="datepicker"
            value="{{ isset($value) ? \Carbon\Carbon::parse($value)->format('Y/m/d') : '' }}" name="{{ $field['name'] }}"
            label="{{ $field['label'] }}" placeholder="{{ $field['placeholder'] ?? '' }}"
            required="{{ $field['is_required'] }}" />
    @break

    {{-- File upload --}}
    @case('file')
        <input type="file" class="form-control" id="{{ $field['name'] }}" name="{{ $field['name'] }}">
    @break

    {{-- Textarea --}}
    @case('textarea')
        <x-form.textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" required="{{ $field['is_required'] }}"
            label="{{ $field['label'] }}" placeholder="{{ $field['placeholder'] ?? '' }}" value="{{ $value }}" />
    @break

    {{-- Select --}}
    @case('select')
        @php
            $options = collect($field['options'] ?? [])
                ->pluck('text', 'value')
                ->toArray();
        @endphp
        <x-form.select class="form-select select2" name="{{ $field['name'] }}" label="{{ $field['label'] }}" :options="$options"
            value="{{ $value }}" placeholder="-- Pilih {{ $field['label'] }} --"
            required="{{ $field['is_required'] }}" />
    @break

    {{-- Checkbox --}}
    @case('checkbox')
        <label class="form-label mb-4">
            {{ $field['label'] }}
        </label>
        @foreach ($field['options'] ?? [] as $option)
            <x-form.checkbox value="{{ $value }}" name="{{ $field['name'] }}[]" label="{{ $option['text'] }}"
                id="{{ $field['name'] }}_{{ $loop->index }}" />
        @endforeach
    @break

    {{-- Radio --}}
    @case('radio')
        @php
            $options = collect($field['options'] ?? [])
                ->pluck('value', 'text')
                ->toArray();
        @endphp
        <x-form.radio name="{{ $field['name'] }}" label="{{ $field['label'] }}" :options="$options" inline=true
            :value="$value" :required="$field['is_required']" />
    @break

    @case('table')
        @php
            $fieldName = $field['name'];

            $tableData = $field['data'] ?? [];

            if (!empty($data) && isset($data[$fieldName])) {
                $tableData = $data[$fieldName];
            }

            $headers = !empty($tableData) ? array_keys($tableData[0]) : [];

            $arrayBaru = array_map(function ($str) {
                $denganSpasi = str_replace('_', ' ', $str);

                return ucwords($denganSpasi);
            }, $headers);
        @endphp

        @if (!empty($headers))
            <label class="form-label mb-4">
                {{ $field['label'] ?? '' }}
            </label>
            <table id="{{ $field['id'] }}" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        @foreach ($arrayBaru as $header)
                            <th>{{ ucfirst($header) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tableData as $rowIndex => $row)
                        <tr>
                            @php $specialCellRendered = false; @endphp

                            @foreach ($headers as $colIndex => $key)
                                @php
                                    $longText = $row[$key] ?? '';
                                @endphp
                                @if ($colIndex === 0)
                                    <td>
                                        @if (strlen($longText) > 40)
                                            <textarea style="height: 100px;" name="{{ $fieldName }}[{{ $rowIndex }}][{{ $key }}]"
                                                class="form-control" value="{{ $row[$key] ?? '' }}">{{ $row[$key] ?? '' }}</textarea>
                                        @else
                                            <input type="text" class="form-control"
                                                name="{{ $fieldName }}[{{ $rowIndex }}][{{ $key }}]"
                                                value="{{ $row[$key] ?? '' }}">
                                        @endif
                                    </td>
                                @elseif (isset($row[$headers[0]]) && $row[$headers[0]] === 'Meningeal Signs' && !$specialCellRendered)
                                    <td colspan="{{ count($headers) - 1 }}">
                                        <input type="text" class="form-control"
                                            name="{{ $fieldName }}[{{ $rowIndex }}][meningeal_signs_detail]"
                                            value="-" readonly>
                                    </td>
                                    @php $specialCellRendered = true; @endphp
                                @elseif (!$specialCellRendered)
                                    <td>
                                        <input type="text" class="form-control"
                                            name="{{ $fieldName }}[{{ $rowIndex }}][{{ $key }}]"
                                            value="{{ $row[$key] ?? '' }}">
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @break

@endswitch
