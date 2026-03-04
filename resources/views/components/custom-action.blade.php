@props([
    'editRoute' => null,
    'deleteRoute' => null,
])

<div class="dropdown">
    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
        <i class="icon-base bx bx-dots-vertical-rounded"></i>
    </button>
    <div class="dropdown-menu">
        @if ($editRoute)
            <a class="dropdown-item" href="{{ $editRoute }}">
                <i class="icon-base bx bx-edit-alt me-2 text-warning"></i> Edit
            </a>
        @endif

        @if ($deleteRoute)
            <a class="dropdown-item delete" href="{{ $deleteRoute }}">
                <i class="icon-base bx bx-trash me-2 text-danger"></i> Delete
            </a>
        @endif
    </div>
</div>
