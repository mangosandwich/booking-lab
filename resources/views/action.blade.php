<div 
    x-data="{
        open: false,
        toggle() {
            this.open = !this.open;

            if (this.open) {
                this.$nextTick(() => {
                    const button = this.$refs.button;
                    const menu   = this.$refs.menu;
                    const rect   = button.getBoundingClientRect();

                    menu.style.top  = rect.bottom + 8 + 'px';
                    menu.style.left = rect.right - menu.offsetWidth + 'px';
                });
            }
        }
    }"
    class="inline-block"
>

    <!-- BUTTON -->
    <button
        x-ref="button"
        @click="toggle"
        class="px-3 py-1.5 text-xs font-semibold bg-zinc-900 text-white rounded-xl hover:bg-zinc-800 transition flex items-center gap-1 cursor-pointer"
    >
        Action
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <!-- DROPDOWN -->
    <div
        x-show="open"
        x-ref="menu"
        @click.away="open = false"
        x-transition
        class="fixed w-44 bg-white rounded-2xl shadow-xl border border-zinc-200 overflow-hidden z-[9999]"
        style="display:none"
    >

        @foreach ($actions as $key => $item)

            @php
                $class = 'action text-zinc-700 hover:bg-zinc-50';
                $icon  = 'eye';

                if ($key == 'Delete') {
                    $class = 'delete text-red-600 hover:bg-red-50';
                    $icon  = 'trash-2';
                } elseif ($key == 'Edit') {
                    $icon = 'pencil';
                } elseif ($key == 'Approve') {
                    $class = 'approve';
                    $icon = 'check-circle';
                }
            @endphp

            @if ($key == 'Delete')
                <div class="border-t border-zinc-100 my-1"></div>
            @endif

            <a href="{{ $item }}"
               class="flex items-center gap-2 px-4 py-2 text-xs font-medium transition {{ $class }}">
                
                <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
                {{ $key }}
            </a>

        @endforeach

    </div>
</div>