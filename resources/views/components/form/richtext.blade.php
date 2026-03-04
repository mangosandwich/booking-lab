@props([
    'name',
    'id' => null,
    'label' => '',
    'value' => '',
    'placeholder' => 'Tulis sesuatu di sini...',
    'required' => false,
])

@php
    $editorId = $id ?? 'editor_' . Str::slug($name, '_');
    $toolbarId = 'toolbar_' . $editorId;
@endphp

@push('css')
    <style>
        .ql-editor {
            min-height: 250px;
        }

        .ql-toolbar {
            border: 1px solid #dee2e6;
            border-bottom: 0;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
        }

        .ql-container.ql-snow {
            border: 1px solid #dee2e6;
            border-bottom-left-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }
    </style>
@endpush
@php
    $safeValue = html_entity_decode($value, ENT_QUOTES, 'UTF-8');
    $decodedPlaceholder = html_entity_decode($placeholder, ENT_QUOTES, 'UTF-8');
@endphp
<div class="mb-3">
    @if ($label)
        <label class="form-label">{{ $label }} {!! $required ? '<span class="text-danger">*</span>' : '' !!}</label>
    @endif

    <input type="hidden" name="{{ $name }}" id="{{ $id ?? $name }}" value="{{ $value }}">

    <div id="{{ $toolbarId }}">
        <span class="ql-formats">
            <button class="ql-bold btn btn-light border-0"><i class="bi bi-type-bold"></i></button>
            <button class="ql-italic btn btn-light border-0"><i class="bi bi-type-italic"></i></button>
            <button class="ql-underline btn btn-light border-0"><i class="bi bi-type-underline"></i></button>
        </span>
        <span class="ql-formats">
            <button class="ql-list btn btn-light border-0" value="ordered"><i class="bi bi-list-ol"></i></button>
            <button class="ql-list btn btn-light border-0" value="bullet"><i class="bi bi-list-ul"></i></button>
        </span>
        <span class="ql-formats">
            <button class="ql-link btn btn-light border-0"><i class="bi bi-link"></i></button>
            <button class="ql-image btn btn-light border-0"><i class="bi bi-image"></i></button>
        </span>
    </div>
    <div id="{{ $editorId }}">
        {!! $safeValue ?: '<p></p>' !!}
    </div>
</div>

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quill_{{ $editorId }} = new Quill('#{{ $editorId }}', {
                modules: {
                    toolbar: {
                        container: '#{{ $toolbarId }}',
                        handlers: {
                            image: function imageHandler() {
                                const input = document.createElement('input');
                                input.type = 'file';
                                input.accept = 'image/*';
                                input.click();

                                input.onchange = () => {
                                    const file = input.files[0];
                                    if (file) {
                                        const reader = new FileReader();
                                        reader.onload = (e) => {
                                            const range = quill_{{ $editorId }}
                                                .getSelection(true);
                                            quill_{{ $editorId }}.insertEmbed(range.index,
                                                'image', e.target.result);
                                        };
                                        reader.readAsDataURL(file);
                                    }
                                };
                            }
                        }
                    },
                    imageResize: {
                        displaySize: true
                    }
                },
                theme: 'snow',
                placeholder: {!! json_encode($decodedPlaceholder) !!},
            });

            const hiddenInput = document.querySelector('input[name="{{ $name }}"]');
            quill_{{ $editorId }}.on('text-change', function() {
                hiddenInput.value = quill_{{ $editorId }}.root.innerHTML;
            });
        });
    </script>
@endpush
