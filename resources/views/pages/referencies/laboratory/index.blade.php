<x-master-layout>
    <div class="space-y-6 py-6">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-zinc-900">
                Laboratory
            </h3>

            <button onclick="openCreateModal()"
                class="flex items-center gap-2 px-4 py-2 bg-zinc-900 text-white text-sm font-medium rounded-xl hover:bg-zinc-800 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add Laboratory
            </button>
        </div>
        <div id="empty-state" class="hidden col-span-full flex flex-col items-center justify-center py-20">
                <dotlottie-wc src="https://lottie.host/f8252012-058a-4c84-83d6-eda344ca11f2/NI5Wt6xeVx.lottie"
                    style="width: 350px; height: 350px; margin:auto;" autoplay loop>
                </dotlottie-wc>

                <p class="mt-4 text-gray-500 text-lg font-medium">
                    No Laboratories Found
                </p>
            </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="lab-grid">
            @foreach ($labs as $lab)
                <div id="lab-card-{{ $lab->id }}"
                    class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm group">

                    <div class="h-40 relative">
                        <img src="{{ $lab->image }}" class="w-full h-full object-cover" referrerpolicy="no-referrer">

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white">
                            <h4 class="font-bold">{{ $lab->name }}</h4>

                            <span class="px-2 py-0.5 bg-emerald-500 text-white rounded-md text-[10px] font-bold">
                               {{ (int) $lab->is_active === 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-5 space-y-4">
                        <p class="text-xs text-zinc-500 line-clamp-2">
                            {{ $lab->description }}
                        </p>

                        <div class="flex items-center justify-between text-xs font-bold text-zinc-900">
                            <span class="flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-zinc-400"></i>
                                {{ $lab->location }}
                            </span>

                            <div class="flex items-center gap-1.5">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $lab->theme_color }}">
                                </div>
                                {{ $lab->theme_color }}
                            </div>
                        </div>

                        <div class="pt-4 border-t border-zinc-100 flex gap-2">
                            <button onclick="editLab({{ json_encode($lab) }})"
                                class="flex-1 text-xs py-2 bg-zinc-100 hover:bg-zinc-200 rounded-xl transition">
                                Edit Details
                            </button>

                            <form method="POST" action="{{ route('referencies.laboratories.destroy', $lab->id) }}"
                                class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div id="labModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 transition-all duration-300">
        <div class="absolute inset-0 bg-zinc-900/40 backdrop-blur-sm" onclick="closeModal()"></div>

        <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden transform transition-all duration-300 scale-95 opacity-0"
            id="modalContent">

            <div class="p-6 border-b border-zinc-100 flex items-center justify-between">
                <h3 id="modalTitle" class="text-lg font-bold text-zinc-900">Add New Laboratory</h3>
                <button onclick="closeModal()"
                    class="p-2 hover:bg-zinc-100 rounded-full transition-colors text-zinc-400">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="form_action" method="POST" action="{{ route('referencies.laboratories.store') }}"
                class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formMethod">

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-zinc-700">Laboratory Name</label>
                    <input type="text" name="name" placeholder="e.g., Advanced Physics Lab"
                        class="w-full px-4 py-2.5 bg-white border border-zinc-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition-all text-sm"
                        required>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-zinc-700">Description</label>
                    <textarea name="description"
                        class="w-full px-4 py-2.5 bg-white border border-zinc-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition-all text-sm min-h-[100px]"
                        placeholder="Describe the lab facilities..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-zinc-700">Location</label>
                        <input type="text" name="location" placeholder="e.g. Gedung FAI lantai 1"
                            class="w-full px-4 py-2.5 bg-white border border-zinc-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition-all text-sm">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-zinc-700">Theme Color</label>
                        <div class="flex gap-2">
                            <input type="color" name="theme_color" id="colorPicker"
                                class="w-10 h-10 p-1 bg-white border border-zinc-200 rounded-xl cursor-pointer">
                            <input type="text" id="colorText" placeholder="#000000"
                                class="flex-1 px-3 py-2 bg-white border border-zinc-200 rounded-xl text-sm font-mono focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-zinc-700">Image URL</label>
                    <input type="text" name="image" placeholder="https://images.unsplash.com/..."
                        class="w-full px-4 py-2.5 bg-white border border-zinc-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition-all text-sm">
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="closeModal()"
                        class="flex-1 px-4 py-2.5 bg-zinc-100 text-zinc-700 font-medium rounded-xl hover:bg-zinc-200 transition-colors text-sm">
                        Cancel
                    </button>
                    <button type="submit" id="submitBtn"
                        class="flex-1 px-4 py-2.5 bg-zinc-900 text-white font-medium rounded-xl hover:bg-zinc-800 transition-colors text-sm">
                        Create Laboratory
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('js')
        <script>
            $(function() {
                $('#form_action').on('submit', function(e) {
                    e.preventDefault();

                    const form = $(this);
                    const formData = new FormData(this);
                    const url = form.attr('action');
                    const method = $('#formMethod').val() || 'POST';

                    $.ajax({
                        url: url,
                        type: 'POST', 
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            form.find(".border-red-500").removeClass("border-red-500");
                            form.find(".text-red-500").remove();
                            if (typeof submitLoader === 'function') submitLoader().show();
                        },
                        success: function(res) {
                            showToast(res.status, res.message);

                            if (res.data) {
                                if (method === 'PUT') {
                                    updateLabCard(res.data);
                                } else {
                                    addNewLabCard(res.data);
                                }
                            }
                            closeModal();
                        },
                        error: function(err) {
                            if (err.status === 422) {
                                const errors = err.responseJSON.errors;
                                Object.entries(errors).forEach(([key, message]) => {
                                    $(`[name="${key}"]`).addClass("border-red-500")
                                        .after(
                                            `<p class="mt-1 text-sm text-red-500">${message}</p>`
                                        );
                                });
                            }
                            showToast("error", err.responseJSON?.message || "Something went wrong");
                        },
                        complete: function() {
                            if (typeof submitLoader === 'function') submitLoader().hide();
                        }
                    });
                });
            });

            function getLabCardHtml(lab) {
                const isActive = (lab.is_active === undefined || lab.is_active === null) ? 1 : Number(lab.is_active);
                const labJson = JSON.stringify(lab).replace(/"/g, '&quot;');

                return `
    <div id="lab-card-${lab.id}" class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm group">
        <div class="h-40 relative">
            <img src="${lab.image}" 
                 class="w-full h-full object-cover" 
                 referrerpolicy="no-referrer">

            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white">
                <h4 class="font-bold">${lab.name}</h4>
                <span class="px-2 py-0.5 bg-emerald-500 text-white rounded-md text-[10px] font-bold">
                  ${Number(isActive) === 1 ? 'Active' : 'Inactive'}
                </span>
            </div>
        </div>

        <div class="p-5 space-y-4">
            <p class="text-xs text-zinc-500 line-clamp-2">
                ${lab.description || ''}
            </p>

            <div class="flex items-center justify-between text-xs font-bold text-zinc-900">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="w-4 h-4 text-zinc-400"></i>
                    ${lab.location || 'No Location'}
                </span>

                <div class="flex items-center gap-1.5">
                    <div class="w-3 h-3 rounded-full" style="background:${lab.theme_color}"></div>
                    ${lab.theme_color}
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-100 flex gap-2">
                <button onclick='editLab(${labJson})' 
                    class="flex-1 text-xs py-2 bg-zinc-100 hover:bg-zinc-200 rounded-xl transition">
                    Edit Details
                </button>
                
                <form method="POST" action="/referencies/laboratories/${lab.id}" class="delete-form">
                    <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="p-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 transition">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    `;
            }

            function checkEmptyState() {
                if ($("#lab-grid").children().length === 0) {
                    $("#empty-state").removeClass("hidden");
                } else {
                    $("#empty-state").addClass("hidden");
                }
            }

            $(function() {
                checkEmptyState();
            });

            function addNewLabCard(lab) {
                const html = getLabCardHtml(lab);
                $("#lab-grid").prepend(html);
                if (window.lucide) lucide.createIcons();

                checkEmptyState();
            }

            function updateLabCard(lab) {
                const html = getLabCardHtml(lab);
                $(`#lab-card-${lab.id}`).replaceWith(html);
                if (window.lucide) lucide.createIcons();
            }
        </script>
        <script>
            $(document).on("submit", ".delete-form", function(e) {
                e.preventDefault();
                const form = $(this);
                const url = form.attr("action");
                const card = form.closest(".group");
                showConfirmModal(function() {
                    $.ajax({
                        url: url,
                        type: "POST",
                        data: form.serialize(),
                        success: function(res) {
                            card.fadeOut(300, function() {
                                $(this).remove();
                                checkEmptyState();
                            });
                            closeModal();
                            showToast(res.status, res.message);
                        },
                        error: function(err) {
                            showToast("error", err.responseJSON?.message || "Delete failed");
                        }
                    });

                });
            });
        </script>
        <script>
            $('#colorPicker').on('input', function() {
                $('#colorText').val($(this).val().toUpperCase());
            });
            $('#colorText').on('input', function() {
                let val = $(this).val();
                if (/^#[0-9A-F]{6}$/i.test(val)) {
                    $('#colorPicker').val(val);
                }
            });

            function openCreateModal() {
                $('#form_action').attr('action', "{{ route('referencies.laboratories.store') }}");
                $('#formMethod').val('POST');
                $('#modalTitle').text('Add New Laboratory');
                $('#submitBtn').text('Create Laboratory');
                $('#form_action')[0].reset();

                showModalEffect();
            }

            function editLab(lab) {
                console.log("Data Lab yang diterima:", lab);
                $('#form_action').attr('action', `/referencies/laboratories/${lab.id}`);
                $('#formMethod').val('PUT');
                $('#modalTitle').text('Edit Laboratory');
                $('#submitBtn').text('Save Changes');

                $('input[name="name"]').val(lab.name);
                $('textarea[name="description"]').val(lab.description);
                $('input[name="location"]').val(lab.location);
                $('input[name="theme_color"]').val(lab.theme_color);
                $('#colorText').val(lab.theme_color.toUpperCase());
                $('input[name="image"]').val(lab.image);

                showModalEffect();
            }

            function showModalEffect() {
                $('#labModal').removeClass('hidden').addClass('flex');
                setTimeout(() => {
                    $('#modalContent').removeClass('scale-95 opacity-0').addClass('scale-100 opacity-100');
                }, 10);
            }

            function closeModal() {
                $('#modalContent').removeClass('scale-100 opacity-100').addClass('scale-95 opacity-0');
                setTimeout(() => {
                    $('#labModal').addClass('hidden').removeClass('flex');
                }, 200);
            }
        </script>
    @endpush
</x-master-layout>
