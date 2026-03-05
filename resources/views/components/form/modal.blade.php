@props(['size' => 'lg', 'title', 'action' => null, 'closable' => true])

@php
$sizeClass = match($size) {
    'sm' => 'max-w-md',
    'lg' => 'max-w-2xl',
    'xl' => 'max-w-4xl',
    'fullscreen' => 'max-w-full h-full',
    default => 'max-w-2xl'
};
@endphp

<div class="relative w-full {{ $sizeClass }} p-4">
    <div class="relative bg-white rounded-2xl shadow-lg">

        <form id="form_action" action="{{ $action }}" method="post">
            @csrf

            <!-- Header -->
            <div class="flex items-center justify-between p-5 border-b border-zinc-200">
                <h3 class="text-lg font-bold text-zinc-900">
                    {{ $title }}
                </h3>

                @if($closable)
                    <button type="button"
                        class="text-zinc-400 hover:text-zinc-900 modal-close">
                        ✕
                    </button>
                @endif
            </div>

            <!-- Body -->
            <div class="p-5 max-h-[70vh] overflow-y-auto">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-2 p-5 border-t border-zinc-200">
                <button type="button"
                    class="modal-close px-4 py-2 text-sm rounded-xl bg-zinc-100 hover:bg-zinc-200">
                    Close
                </button>

                @if($action)
                <button type="submit"
                    class="px-4 py-2 text-sm rounded-xl bg-zinc-900 text-white hover:bg-zinc-800">
                    Save
                </button>
                @endif
            </div>
        </form>
    </div>
</div>