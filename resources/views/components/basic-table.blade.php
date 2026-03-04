@props(['documents' => [], 'formId' => null])

<table class="table">
    <thead>
        <tr>
            @if (!empty($documents))
                <th>No</th>
                @foreach (array_keys($documents[0]) as $key)
                    @if ($key !== 'id')
                        <th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                    @endif
                @endforeach
                <th>Action</th>
            @else
                <th colspan="100%" class="text-center">No Data</th>
            @endif
        </tr>
    </thead>

    <tbody class="table-border-bottom-0">
        @forelse ($documents as $index => $doc)
            <tr>
                <td>{{ $index + 1 }}</td>

                @foreach ($doc as $key => $value)
                    @if ($key !== 'id')
                        <td>{{ $value }}</td>
                    @endif
                @endforeach
                <td>
                    <div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="icon-base bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item btn-delete" href="javascript:void(0);" data-id="{{ $doc['id'] }}"
                                data-form="{{ $formId }}">
                                <i class="icon-base bx bx-trash text-danger me-2"></i> Delete
                            </a>
                        </div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="100%" class="text-center">Tidak ada data document</td>
            </tr>
        @endforelse
    </tbody>
</table>
