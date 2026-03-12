<x-error-layout>
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="max-w-xl w-full text-center">
            
            <img src="{{ asset('assets/images/samples/error-403-2.svg') }}" 
                 alt="Forbidden" 
                 class="mx-auto h-64 w-auto mb-8" />
            
            <h1 class="text-6xl font-extrabold text-gray-800 tracking-tight mb-4">FORBIDDEN</h1>
            
            @if (isset($exception) && $exception->getMessage())
                <p class="text-lg text-gray-600 mb-8">
                    {{ $exception->getMessage() }}
                </p>
            @else
                <p class="text-lg text-gray-600 mb-8">
                    Anda tidak memiliki izin untuk mengakses halaman ini.
                </p>
            @endif

            <a href="{{ url()->previous() }}" 
               class="inline-block px-8 py-3 text-sm font-semibold text-red-600 border-2 border-red-600 rounded-full hover:bg-red-600 hover:text-white transition duration-300">
                Go Back
            </a>
        </div>
    </div>
</x-error-layout>