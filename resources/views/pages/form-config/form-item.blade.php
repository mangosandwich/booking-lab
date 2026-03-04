<x-master-layout>
    @push('css')
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2-bootstrap-5-theme.min.css" />
    @endpush
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/select2.js"></script>
        <script src="{{ asset('') }}assets/js/pages/select2.min.js"></script>
        <script src="{{ asset('') }}assets/js/pages/form-builder.js"></script>
    @endpush

    <div class="row d-flex justify-content-start">
        <div class="col order-md-2 order-first">
            <nav aria-label="breadcrumb" class="float-start float-lg-start">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">Home</a>
                    </li>
                    <li class="breadcrumb-item">{{ $title }}</li>
                    <li class="breadcrumb-item active">Create Item</li>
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
            <div class="container mt-4">
                <form id="formConfigForm" method="POST" action="{{ $action ?? null }}"
                    enctype="application/x-www-form-urlencoded">
                    @csrf

                    <div id="childrenContainer">
                        <div class="row mb-3">
                            <div class="col-12"></div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 d-flex justify-content-start">
                            <button type="submit" class="btn btn-success">Save Configuration</button>
                            <a href="{{ route('form-config.show', $formId) }}" class="btn btn-secondary ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="btn-floating">
            <button type="button" id="btnAddChild" class="btn btn-primary">
                <i class="icon-base bx bx-plus text-white me-2"></i>
                Add Section
            </button>
        </div>
    </div>

    <script>
        const formDefinition = @json($formDefinition ?? []);
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btnAddChild = document.getElementById('btnAddChild');
            btnAddChild.addEventListener('click', () => addChild());

            if (Array.isArray(formDefinition) && formDefinition.length > 0) {
                formDefinition.forEach(child => addChild(child));
            } else {
                addChild();
            }

            document.addEventListener('input', function(e) {
                const builder = e.target.closest('.validation-builder');
                if (!builder) return;

                const requirement = builder.querySelector('.validation-requirement').value;
                const datatype = builder.querySelector('.validation-datatype').value;
                const min = builder.querySelector('.validation-min').value;
                const max = builder.querySelector('.validation-max').value;

                let rules = [];
                if (requirement) rules.push(requirement);
                if (datatype) rules.push(datatype);
                if (min) rules.push(`min:${min}`);
                if (max) rules.push(`max:${max}`);

                builder.querySelector('.validation-final').value = rules.join('|');
            });

            handleFormSubmit('#formConfigForm')
        });
    </script>
</x-master-layout>
