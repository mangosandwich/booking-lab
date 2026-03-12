@props(['messages'])

@if ($messages)
    @foreach ((array) $messages as $message)
        <div class="text-sm text-red-500 mt-2">
            {{ $message }}
        </div>
    @endforeach
@endif