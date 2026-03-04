@props([
    'action' => null,
    'data' => null,
    'formDefinition' => [],
])

<form class="form-tab" action="{{ $action ?? null }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <x-form.input name="module" label="Module" type="text" value="{{ old('module', $data->module ?? '') }}"
                :readonly="!$action" :required="$action" />
        </div>
        <div class="col-md-6">
            <x-form.input name="title" label="Title" type="text" value="{{ old('title', $data->title ?? '') }}"
                :readonly="!$action" :required="$action" />
        </div>
    </div>

    @if (!empty($data->id))
        <div class="row d-flex justify-content-end align-items-center">
            <div class="col-md-6 my-3 d-flex justify-content-end gap-2">
                <a href="{{ route('form-config.createConfig', $data->id) }}" class="action btn btn-primary">
                    <span class="bx bx-plus"></span> Add Config
                </a>
                <a href="{{ route('form-config.previewForm', ['module' => $data->module]) }}" class="btn btn-success">
                    <span class="bx bx-search"></span> Preview
                </a>
            </div>
        </div>
    @else
        <button type="submit" class="btn btn-primary mb-5 float float-end">Submit</button>
    @endif

</form>
<div id="basic-table-container-{{ $data->id }}">
    <table id="form-config" class="table table-hover">
        <thead>
            <tr></tr>
        </thead>
        <tbody class="table-border-bottom-0"></tbody>
    </table>
</div>
