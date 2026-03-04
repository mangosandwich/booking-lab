@props([
    'size' => 'lg',
    'title',
    'action' => null,
    'closable' => true
])

@php
    $sizeClass = match ($size) {
        'sm' => 'max-w-md',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        'fullscreen' => 'w-full h-full max-w-full',
        default => 'max-w-2xl',
    };
@endphp

<div class="w-full {{ $sizeClass }}">

    <form id="form_action" action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-100">
            <h2 class="text-lg font-bold text-zinc-900">
                {{ $title }}
            </h2>

            @if($closable)
                <button type="button"
                        class="modal-close p-2 hover:bg-zinc-100 rounded-xl transition">
                    ✕
                </button>
            @endif
        </div>

        {{-- Body --}}
        <div class="px-6 py-5 max-h-[70vh] overflow-y-auto">
            {{ $slot }}
        </div>

        {{-- Footer --}}
        <div class="flex justify-end gap-3 px-6 py-4 border-t border-zinc-100">

            <button type="button"
                    class="modal-close px-4 py-2 bg-zinc-100 hover:bg-zinc-200 rounded-xl text-sm transition">
                Close
            </button>

            @if($action)
                <button type="submit"
                        class="px-5 py-2 bg-zinc-900 hover:bg-zinc-800 text-white rounded-xl text-sm font-medium transition">
                    Save
                </button>
            @endif

        </div>

    </form>

</div>