<x-master-layout>
   <div class="py-6 space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-bold text-zinc-900">Configuration Access Role</h1>

            <div class="flex items-center gap-3">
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
        {{ $dataTable->scripts() }}

        <script>
            const datatable = "role-table";

            function handleCheckMenu() {
                $(".parent").on("click", function() {
                    const childs = $(this).parents("tr").find(".child");
                    childs.prop("checked", this.checked);
                });

                $(".child").on("click", function() {
                    const parent = $(this).parents("tr");
                    const childs = parent.find(".child");
                    const checked = parent.find(".child:checked");

                    parent.find(".parent").prop("checked", checked.length == childs.length);
                });

                $(".parent").each(function() {
                    const parent = $(this).parents("tr");
                    const childs = parent.find(".child");
                    const checked = parent.find(".child:checked");

                    parent.find(".parent").prop("checked", checked.length == childs.length);
                });
            }

            handleAction(datatable, function() {
                handleCheckMenu();

                $(".search").on("keyup", function() {
                    const search = this.value.toLowerCase();
                    $("#menu-permissions tr").show().filter(function(i, item) {
                        return item.innerText.toLowerCase().indexOf(search) == -1;
                    }).hide();
                });

                $(".copy-role").on("change", function() {
                    handleAjax(`{{ url('configuration/access-role') }}/${this.value}/role`)
                        .onSuccess(function(res) {
                            $("#menu-permissions").html(res);
                            handleCheckMenu();
                        }, false)
                        .execute();
                });
            });
            handleDelete(datatable);
        </script>
    @endpush
</x-master-layout>
