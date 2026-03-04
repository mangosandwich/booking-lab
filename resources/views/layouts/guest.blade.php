<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LabBook - Laboratory Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet"
        href="{{ asset('') }}assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css" />
         <link rel="stylesheet" href="{{ asset('') }}assets/css/pages/datatables.css" />
    <script src="https://unpkg.com/lucide@latest"></script>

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
    </style>
</head>

<body class="bg-zinc-50 text-zinc-900 selection:bg-zinc-900 selection:text-white">
    {{ $slot }}
</body>
<script>
    $(document).ready(function() {
        lucide.createIcons();
    });
    
</script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>

</html>
