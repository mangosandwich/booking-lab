<x-master-layout>

    @push('css')
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/select2-bootstrap-5-theme.min.css" />
        <style>
            #genogramContainer {
                width: 100%;
                height: 730px;
                border: 1px solid #ddd;
            }

            .topbar {
                margin-bottom: 8px;
                display: flex;
                gap: 8px;
                align-items: center;
            }

            button {
                padding: 6px 10px;
                border-radius: 6px;
                border: 1px solid #ccc;
                background: #f7f7f7;
                cursor: pointer;
            }
        </style>
    @endpush
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/select2.js"></script>
        <script src="{{ asset('') }}assets/js/pages/select2.min.js"></script>
    @endpush

    <div class="topbar">
        <h2 style="margin:0">Genogram Builder</h2>
        <div style="flex:1"></div>
        <button id="btnZoomIn">Zoom +</button>
        <button id="btnZoomOut">Zoom −</button>
        <button id="btnCenter">Center</button>
        <button id="btnAddPerson" class="btn btn-primary">+ Tambah Person</button>
    </div>

    <div id="genogramContainer">
        <div id="genogramDiagram" style="width:100%; height:100%;"></div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Person</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><strong>Key:</strong> <span id="detailKey"></span></div>
                    <div class="mb-2"><strong>Nama:</strong> <span id="detailName"></span></div>
                    <div class="mb-2"><strong>Sex:</strong> <span id="detailSex"></span></div>
                    <div class="mb-2"><strong>Twin:</strong> <span id="detailTwin"></span></div>
                    <div class="mb-2"><strong>Father:</strong> <span id="detailFather"></span></div>
                    <div class="mb-2"><strong>Mother:</strong> <span id="detailMother"></span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="addPersonForm" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Person Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" name="n" required placeholder="John Doe / JD">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sex</label>
                        <select class="form-select" name="s" required>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Twin (opsional)</label>
                        <input type="text" class="form-control" name="t" placeholder="mis. 'd' jika kembar">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Father Key</label>
                        <select class="form-control" name="f" id="fatherSelect">
                            <option value="">-- Pilih Ayah --</option>
                            @foreach ($genodata as $item)
                                @if (isset($item['s']) && $item['s'] === 'M')
                                    <option value="{{ $item['key'] }}" data-ux="{{ $item['ux'] ?? '' }}">
                                        {{ $item['n'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mother Key</label>
                        <select class="form-control" name="m" id="motherSelect">
                            <option value="">-- Pilih Ibu --</option>
                            @foreach ($genodata as $item)
                                @if (isset($item['s']) && $item['s'] === 'F')
                                    <option value="{{ $item['key'] }}" data-vir="{{ $item['vir'] ?? '' }}">
                                        {{ $item['n'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Couple Key</label>
                        <select class="form-control" name="couple" id="coupleSelect">
                            <option value="">-- Pilih Suami/istri --</option>
                            @foreach ($genodata as $item)
                                @if (!isset($item['ux']) && !isset($item['ux']))
                                    <option value="{{ $item['key'] }}">
                                        {{ $item['n'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        @php
                            $diagnoses = [
                                'Asma' => 'A',
                                'Hipertensi' => 'B',
                                'Displidemia' => 'C',
                                'Hiperurisemia' => 'D',
                                'Obesitas' => 'E',
                                'Stroke' => 'F',
                                'Penyakit Ginjal' => 'G',
                                'Dispepsia' => 'H',
                                'Alergi' => 'I',
                                'Keganasan' => 'J',
                                'Trauma' => 'K',
                                'Pembedahan' => 'L',
                                'Meninggal Dunia' => 'S',
                                'Lainnya' => 'M',
                            ];
                        @endphp
                        <div class="mb-3">
                            <label class="form-label">Diagnosa Penyakit</label>
                            <select class="form-select select2" name="a[]" multiple
                                data-placeholder="-- Pilih Diagnosa --">
                                @foreach ($diagnoses as $label => $value)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    @push('js')
        <script>
            $(document).ready(function() {
                $('.select2').each(function() {
                    const $this = $(this);
                    $this.select2({
                        placeholder: $this.data('placeholder') || '-- Pilih --',
                        allowClear: true,
                        theme: 'bootstrap-5',
                        dropdownParent: $this.closest('.modal'), // ✅ tempelkan ke modal
                        width: '100%'
                    });
                });

                $('select[data-depends-on]').each(function() {
                    // Logika AJAX untuk cascading dropdowns
                });
            });
        </script>

        <script>
            window.GENO_DATA = @json($genodata);
            window.GENO_FOCUS = 4;
        </script>

        <script>
            document.getElementById('btnZoomIn').addEventListener('click', () => {
                if (window.genDiagram) window.genDiagram.commandHandler.increaseZoom();
            });
            document.getElementById('btnZoomOut').addEventListener('click', () => {
                if (window.genDiagram) window.genDiagram.commandHandler.decreaseZoom();
            });
            document.getElementById('btnCenter').addEventListener('click', () => {
                if (window.genDiagram) {
                    window.genDiagram.zoomToFit();
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
                const addModal = new bootstrap.Modal(document.getElementById('addModal'));

                function onNodeClick(nodeData) {
                    if (!nodeData) return;
                    document.getElementById('detailKey').textContent = nodeData.key ?? '-';
                    document.getElementById('detailName').textContent = nodeData.n ?? '(no name)';
                    document.getElementById('detailSex').textContent = nodeData.s ?? '-';
                    document.getElementById('detailTwin').textContent = nodeData.t ?? '-';
                    document.getElementById('detailFather').textContent = nodeData.f ?? '-';
                    document.getElementById('detailMother').textContent = nodeData.m ?? '-';
                    detailModal.show();
                }

                document.getElementById('btnAddPerson').addEventListener('click', () => addModal.show());

                document.getElementById('addPersonForm').addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    let newPerson = {
                        key: Math.floor(Math.random() * 100000),
                        n: formData.get('n'),
                        s: formData.get('s'),
                        t: formData.get('t') || undefined,
                        f: formData.get('f') ? parseInt(formData.get('f')) : undefined,
                        m: formData.get('m') ? parseInt(formData.get('m')) : undefined,
                        a: formData.getAll('a[]') || [],
                    };

                    if (newPerson.s === 'M') {
                        newPerson.ux = formData.get('couple') ? parseInt(formData.get('couple')) : undefined;
                    } else if (newPerson.s === 'F') {
                        newPerson.vir = formData.get('couple') ? parseInt(formData.get('couple')) : undefined;
                    }

                    console.log({
                        newPerson
                    })

                    addPerson(newPerson);

                    addModal.hide();
                    this.reset();
                });

                if (typeof createGenogram === 'function') {
                    // createGenogram(dataArray, focusId, onNodeClick)
                    createGenogram(window.GENO_DATA || [], window.GENO_FOCUS || null, onNodeClick);
                } else {
                    console.error('createGenogram() not found - make sure /js/genogram.js is loaded.');
                }

                const fatherSelect = document.getElementById("fatherSelect");
                const motherSelect = document.getElementById("motherSelect");

                // Jika Father dipilih → set Mother otomatis
                fatherSelect.addEventListener("change", function() {
                    const selectedOption = fatherSelect.options[fatherSelect.selectedIndex];
                    const uxKey = selectedOption.getAttribute("data-ux");

                    if (uxKey) {
                        motherSelect.value = uxKey;
                    }
                });

                // Jika Mother dipilih → set Father otomatis
                motherSelect.addEventListener("change", function() {
                    const selectedOption = motherSelect.options[motherSelect.selectedIndex];
                    const virKey = selectedOption.getAttribute("data-vir");
                    if (virKey) {
                        fatherSelect.value = virKey;
                    }
                });
            });
        </script>
    @endpush
</x-master-layout>
