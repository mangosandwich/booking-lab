<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Menu') | {{ config('app.name', 'LABORATORY MANAGEMENT') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .fc {
            font-family: inherit;
        }

        .fc .fc-button-primary {
            background-color: #18181b;
            border-color: #18181b;
            border-radius: 0.75rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }

        .fc .fc-button-primary:hover {
            background-color: #27272a;
            border-color: #27272a;
        }

        .fc .fc-button-primary:disabled {
            background-color: #71717a;
            border-color: #71717a;
        }

        .fc .fc-toolbar-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #18181b;
        }

        .fc-theme-standard td,
        .fc-theme-standard th {
            border-color: #e4e4e7;
        }

        .fc .fc-col-header-cell-cushion {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #71717a;
            padding: 0.75rem 0;
        }

        .fc .fc-day-today {
            background-color: transparent !important;
        }

        .fc .fc-day-today .fc-col-header-cell-cushion,
        .fc .fc-day-today .fc-daygrid-day-number {
            color: inherit !important;
        }
    </style>
    @stack('css')
</head>

<body class="bg-zinc-50 text-zinc-900 selection:bg-zinc-900 selection:text-white">
    <div class="flex flex-col min-h-screen">
        @include('layouts.header')
        <div id="confirmModal"
            class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        </div>
        <div id="basicModal"
            class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        </div>
        <div id="toastContainer" class="fixed top-5 right-5 z-[9999] space-y-3"></div>

        <main id="main-content" class="relative content-wrapper flex-1 max-w-7xl mx-auto w-full p-6">
            @include('layouts.submenu')
            <div id="loadingOverlay"
                class="absolute inset-0 z-50 hidden items-center justify-center bg-zinc-50/90 backdrop-blur-[2px] rounded-xl transition-all duration-300">
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 border-4 border-zinc-200 border-t-zinc-900 rounded-full animate-spin"></div>
                    <p class="mt-3 text-xs font-semibold text-zinc-500 uppercase tracking-widest animate-pulse">Memuat
                        Data...</p>
                </div>
            </div>
            {{ $slot }}
        </main>
    </div>


    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.8.11/dist/dotlottie-wc.js"
        integrity="sha384-7c/5lXpAInNNXZRaoYjNV74xz9GJyBJCemYrQRwW+I5N+2vqqxP49cdnZT5sq+uH" crossorigin="anonymous"
        type="module"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('jsLibrary')
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="{{ asset('') }}assets/js/main.js"></script>
    @stack('js')
    <script>
        function showLoading() {
            $('#loadingOverlay').removeClass('hidden').addClass('flex');
        }

        function hideLoading() {
            $('#loadingOverlay').addClass('hidden').removeClass('flex');
        }
    </script>
    <script>
        $(function() {
            lucide.createIcons();
        });
        $(function() {
            let table = window.LaravelDataTables[datatable];
            $('#custom-search').on('keyup', function() {
                table.search(this.value).draw();
            });
        });
    </script>
</body>

</html>
