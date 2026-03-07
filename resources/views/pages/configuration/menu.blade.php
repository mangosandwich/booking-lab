<x-master-layout>
    <div class="py-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-zinc-900">Configuration Menu</h1>

            <div class="flex items-center gap-3">
                @can('create configuration/menu')
                    <a href="{{ route('configuration.menu.create') }}"
                        class="action flex items-center gap-2 px-4 py-2 bg-zinc-900 text-white text-sm font-medium rounded-xl hover:bg-zinc-800 transition">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        Add Menu
                    </a>
                @endcan
                @can('sort configuration/menu')
                    <a href="{{ route('configuration.menu.sort') }}"
                        class="sort inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white text-sm font-medium rounded-xl
               hover:bg-blue-400 transition shadow-sm">

                        <i data-lucide="sort-asc" class="w-4 h-4"></i>
                        Sort Menu
                    </a>
                @endcan
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400"></i>

                    <input id="custom-search" type="text" placeholder="Search menu..."
                        class="pl-9 pr-4 py-2 bg-white border border-zinc-200 rounded-xl text-sm
                              focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                              focus:border-zinc-900 w-64">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm">
            {!! $dataTable->table(['class' => 'w-full text-left border-collapse'], true) !!}
        </div>

    </div>
    @push('js')
        {!! $dataTable->scripts() !!}

        <script>
            const datatable = "menu-table";

            function handleMenuChange() {
                $("[name=level_menu]").on("change", function() {
                    if (this.value == "sub_menu") {
                        $("#main_menu_wrapper").removeClass('d-none');
                    } else {
                        $("#main_menu_wrapper").addClass('d-none');
                    }
                });
            }

            function showIconPreview(select) {
                $(".input-group-text").find("i#preview").removeClass();
                $(".input-group-text").find("i#preview").addClass(select);
            }

            $(".sort").on("click", function(e) {
                e.preventDefault();
                handleAjax(this.href, 'PUT')
                    .onSuccess((res) => {
                        window.location.reload();
                    }, false)
                    .execute();
            });

            handleAction(datatable, (res) => {
                handleMenuChange()
            });
            handleDelete(datatable)
        </script>
    @endpush
</x-master-layout>
