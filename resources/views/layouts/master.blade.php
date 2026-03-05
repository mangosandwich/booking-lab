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
    @stack('css')
</head>

<body class="bg-zinc-50 text-zinc-900 selection:bg-zinc-900 selection:text-white">
    <div class="flex flex-col min-h-screen">
        @include('layouts.header')
        <div id="confirmModal"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        </div>
        <div id="basicModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm">
        </div>
        <div id="toastContainer" class="fixed top-5 right-5 z-50 space-y-3"></div>
        <main id="main-content" class="content-wrapper flex-1 max-w-7xl mx-auto w-full p-6">
            {{-- <div id="dashboard-view" class="tab-content grid grid-cols-1 lg:grid-cols-12 gap-8">
                <aside class="lg:col-span-3 space-y-6">
                    <h3 class="text-sm font-bold text-zinc-400 uppercase tracking-widest mb-4">Available Labs</h3>
                    <div id="labs-list" class="space-y-3">
                    </div>
                    <div class="p-5 bg-zinc-900 rounded-3xl text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <h4 class="font-bold mb-2 text-sm">Need Help?</h4>
                            <p class="text-[10px] text-zinc-400 mb-4">Contact the lab technician for special equipment
                                requests.</p>
                            <button
                                class="w-full bg-white text-zinc-900 py-2 rounded-xl font-bold text-xs hover:bg-zinc-100 transition-all">Contact
                                Support</button>
                        </div>
                        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/5 rounded-full blur-2xl"></div>
                    </div>
                </aside>

                <section class="lg:col-span-9">
                    <div id="calendar-empty" class="w-full h-full">
                        <div
                            class="h-full flex flex-col items-center justify-center text-center p-12 bg-zinc-100/50 rounded-3xl border-2 border-dashed border-zinc-200">

                            <div
                                class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-6 shadow-sm">
                                <i data-lucide="alert-circle" class="w-10 h-10 text-zinc-300"></i>
                            </div>

                            <h3 class="text-xl font-bold text-zinc-900">No Lab Selected</h3>

                            <p class="text-zinc-500 max-w-xs mt-2">
                                Please select a laboratory from the sidebar to
                                view its schedule and make a booking.
                            </p>

                        </div>
                    </div>
                    <div id="calendar-container"
                        class="hidden h-full p-6 bg-white rounded-3xl border border-zinc-200 min-h-[600px]">
                        <div class="mb-6 flex items-center justify-between">
                            <div>
                                <h2 id="selected-lab-name" class="text-xl font-bold"></h2>
                                <p class="text-zinc-500 text-sm">Select a time slot to book this laboratory</p>
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-100">Available
                                Today</span>
                        </div>
                        <div id="calendar" class="flex-1"></div>
                    </div>
                </section>
            </div> --}}

            <div id="admin-view" class="tab-content space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    <!-- Total Bookings -->
                    <div class="bg-white p-6 rounded-3xl border border-zinc-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2.5 rounded-xl bg-blue-50">
                                <i data-lucide="calendar" class="w-5 h-5 text-blue-600"></i>
                            </div>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-blue-100 text-blue-600">
                                Live
                            </span>
                        </div>
                        <p class="text-sm font-medium text-zinc-500">Total Bookings</p>
                        <p id="stat-bookings" class="text-2xl font-bold text-zinc-900 mt-1">0</p>
                    </div>

                    <!-- Active Labs -->
                    <div class="bg-white p-6 rounded-3xl border border-zinc-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2.5 rounded-xl bg-emerald-50">
                                <i data-lucide="map-pin" class="w-5 h-5 text-emerald-600"></i>
                            </div>
                            <span
                                class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-600">
                                Live
                            </span>
                        </div>
                        <p class="text-sm font-medium text-zinc-500">Active Labs</p>
                        <p id="stat-labs" class="text-2xl font-bold text-zinc-900 mt-1">0</p>
                    </div>

                    <!-- Total Capacity -->
                    <div class="bg-white p-6 rounded-3xl border border-zinc-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2.5 rounded-xl bg-violet-50">
                                <i data-lucide="users" class="w-5 h-5 text-violet-600"></i>
                            </div>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-violet-100 text-violet-600">
                                Live
                            </span>
                        </div>
                        <p class="text-sm font-medium text-zinc-500">Total Capacity</p>
                        <p id="stat-capacity" class="text-2xl font-bold text-zinc-900 mt-1">0</p>
                    </div>

                    <!-- Total Users -->
                    <div class="bg-white p-6 rounded-3xl border border-zinc-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2.5 rounded-xl bg-amber-50">
                                <i data-lucide="users-2" class="w-5 h-5 text-amber-600"></i>
                            </div>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-100 text-amber-600">
                                Live
                            </span>
                        </div>
                        <p class="text-sm font-medium text-zinc-500">Total Users</p>
                        <p id="stat-users" class="text-2xl font-bold text-zinc-900 mt-1">0</p>
                    </div>

                </div>

                <div id="tab-bookings"
                    class="admin-tab-content space-y-6 transform scale-[0.98] opacity-0 hidden transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-zinc-900">Recent Bookings</h3>

                        <div class="relative">
                            <i data-lucide="search"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-400"></i>
                            <input id="booking-search" type="text" placeholder="Search bookings..."
                                class="pl-9 pr-4 py-2 bg-white border border-zinc-200 rounded-xl text-sm
                       focus:outline-none focus:ring-2 focus:ring-zinc-900/10
                       focus:border-zinc-900 w-64">
                        </div>
                    </div>


                    <!-- Table -->
                    <div class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-zinc-50 border-b border-zinc-200">
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        User</th>
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        Lab</th>
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        Title</th>
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        Time</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest text-right">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody id="bookings-table-body" class="divide-y divide-zinc-100 text-sm">
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="tab-users"
                    class="admin-tab-content space-y-6 transform scale-[0.98] opacity-0 hidden transition-all duration-200">

                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-zinc-900">User Management</h3>

                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-zinc-900 text-white text-sm font-medium rounded-xl hover:bg-zinc-800 transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Add User
                        </button>
                    </div>

                    <div class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-zinc-50 border-b border-zinc-200">
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        User Info</th>
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        Department</th>
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        Role</th>
                                    <th class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-[10px] font-bold text-zinc-400 uppercase tracking-widest text-right">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody id="users-table-body" class="divide-y divide-zinc-100 text-sm"></tbody>
                        </table>
                    </div>
                </div>
                <div id="tab-labs"
                    class="admin-tab-content space-y-6 transform scale-[0.98] opacity-0 hidden transition-all duration-200">

                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-zinc-900">Laboratory Management</h3>

                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-zinc-900 text-white text-sm font-medium rounded-xl hover:bg-zinc-800 transition">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            Add Laboratory
                        </button>
                    </div>

                    <div id="labs-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    </div>
                </div>
            </div>
            @include('layouts.submenu')
            {{ $slot }}
        </main>
    </div>

    {{-- <div id="booking-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-zinc-900/40 backdrop-blur-sm modal-overlay"></div>

        <!-- Panel -->
        <div id="booking-modal-panel"
            class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden
               transform scale-95 opacity-0 transition-all duration-200">

            <!-- Header -->
            <div class="p-6 border-b border-zinc-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-zinc-900">Book Laboratory</h3>
                <button class="p-2 hover:bg-zinc-100 rounded-full transition modal-close">
                    <i data-lucide="x" class="w-5 h-5 text-zinc-400"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-4">

                <!-- Lab Info -->
                <div class="p-4 bg-zinc-50 rounded-2xl border border-zinc-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl overflow-hidden">
                        <img id="modal-lab-image" src="" class="w-full h-full object-cover"
                            referrerpolicy="no-referrer">
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-400 uppercase tracking-wider">
                            Selected Lab
                        </p>
                        <p id="modal-lab-name" class="font-bold text-zinc-900"></p>
                    </div>
                </div>

                <!-- Title -->
                <div class="space-y-1.5">
                    <label class="text-sm font-medium text-zinc-700">
                        Booking Title
                    </label>
                    <input type="text" id="booking-title"
                        class="w-full px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl
                           focus:ring-2 focus:ring-zinc-900/10 outline-none transition-all text-sm"
                        placeholder="e.g., Physics 101 Experiment" autofocus>
                </div>

                <!-- Time -->
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-zinc-500 font-medium mb-1">Start Time</p>
                        <div class="px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl font-mono text-zinc-700">
                            <span id="modal-start-time"></span>
                        </div>
                    </div>

                    <div>
                        <p class="text-zinc-500 font-medium mb-1">End Time</p>
                        <div class="px-4 py-2.5 bg-zinc-50 border border-zinc-200 rounded-xl font-mono text-zinc-700">
                            <span id="modal-end-time"></span>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="pt-4 flex gap-3">
                    <button
                        class="flex-1 bg-zinc-100 text-zinc-700 py-2.5 rounded-xl font-medium hover:bg-zinc-200 transition modal-close">
                        Cancel
                    </button>

                    <button id="confirm-booking-btn"
                        class="flex-1 bg-zinc-900 text-white py-2.5 rounded-xl font-bold
                           hover:bg-zinc-800 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                        Confirm Booking
                    </button>
                </div>

            </div>
        </div>
    </div> --}}

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('jsLibrary')
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.datatables.net/v/bs5/dt-1.12.1/datatables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script src="{{ asset('') }}assets/js/main.js"></script>
    <script>
        $(document).ready(function() {
            let state = {
                currentUser: null,
                selectedLab: null,
                calendar: null,

                users: [{
                        id: 'user-1',
                        name: 'John Doe',
                        email: 'john.doe@university.edu',
                        department: 'Physics',
                        role: 'user'
                    },
                    {
                        id: 'admin-1',
                        name: 'August Ivan',
                        email: 'august.ivan@university.edu',
                        department: 'IT Services',
                        role: 'admin'
                    },
                    {
                        id: 'user-2',
                        name: 'Sarah Williams',
                        email: 'sarah.williams@university.edu',
                        department: 'Chemistry',
                        role: 'user'
                    },
                    {
                        id: 'user-3',
                        name: 'Michael Chen',
                        email: 'michael.chen@university.edu',
                        department: 'Computer Science',
                        role: 'user'
                    },
                    {
                        id: 'user-4',
                        name: 'Emma Johnson',
                        email: 'emma.johnson@university.edu',
                        department: 'Biology',
                        role: 'user'
                    }
                ],

                labs: [{
                        id: 'lab-01',
                        name: 'Physics Lab A',
                        description: 'Equipped with optics and mechanics workstations.',
                        capacity: 20,
                        image: 'https://picsum.photos/seed/physics/800/600',
                        color: '#3b82f6'
                    },
                    {
                        id: 'lab-02',
                        name: 'Chemistry Lab B',
                        description: 'Full chemical hoods and safety equipment.',
                        capacity: 15,
                        image: 'https://picsum.photos/seed/chemistry/800/600',
                        color: '#10b981'
                    },
                    {
                        id: 'lab-03',
                        name: 'Computer Science Lab C',
                        description: 'High-performance workstations and networking gear.',
                        capacity: 30,
                        image: 'https://picsum.photos/seed/computer/800/600',
                        color: '#8b5cf6'
                    },
                    {
                        id: 'lab-04',
                        name: 'Biology Research Lab',
                        description: 'Advanced microscopes and specimen storage.',
                        capacity: 12,
                        image: 'https://picsum.photos/seed/biology/800/600',
                        color: '#f59e0b'
                    },
                    {
                        id: 'lab-05',
                        name: 'Robotics & AI Lab',
                        description: 'Robotics kits and IoT devices.',
                        capacity: 25,
                        image: 'https://picsum.photos/seed/robotics/800/600',
                        color: '#ef4444'
                    }
                ],

                bookings: [{
                    id: '1',
                    labId: 'lab-01',
                    userId: 'user-1',
                    userName: 'John Doe',
                    title: 'Optics Experiment',
                    start: new Date().toISOString().split('T')[0] + 'T09:00:00',
                    end: new Date().toISOString().split('T')[0] + 'T11:00:00'
                }],

                formData: {
                    title: '',
                    start: '',
                    end: ''
                }
            };


            /* ================= INIT ================= */


            function init() {
                renderLabs();
                renderUsersTable();
                renderBookingsTable();
                renderAdminLabs();
                updateStats();
            }
            init();
            $(document).on('click', '.lab-select-btn', function() {
                const labId = $(this).data('id');
                state.selectedLab = state.labs.find(l => l.id === labId);

                renderLabs(); // re-render supaya active border muncul
                initCalendar();
            });

            function initCalendar() {

                if (!state.selectedLab) return;

                // 🔥 SWITCH VIEW
                $('#calendar-empty').addClass('hidden');
                $('#calendar-container').removeClass('hidden');

                // Set nama lab di header
                $('#selected-lab-name').text(state.selectedLab.name);

                // Destroy kalau sudah ada
                if (state.calendar) {
                    state.calendar.destroy();
                    state.calendar = null;
                }

                const calendarEl = document.getElementById('calendar');
                if (!calendarEl) return;

                state.calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'timeGridWeek',
                    slotMinTime: '07:00:00',
                    slotMaxTime: '21:00:00',
                    allDaySlot: false,
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    selectable: true,
                    events: state.bookings
                        .filter(b => b.labId === state.selectedLab.id)
                        .map(b => ({
                            ...b,
                            backgroundColor: state.selectedLab.color,
                            borderColor: state.selectedLab.color
                        })),
                    select: function(info) {
                        state.formData = {
                            title: '',
                            start: info.startStr,
                            end: info.endStr
                        };

                        openModal();
                    }
                });

                state.calendar.render();
            }

            function openModal() {

                $('#modal-lab-image').attr('src', state.selectedLab.image);
                $('#modal-lab-name').text(state.selectedLab.name);

                $('#modal-start-time').text(formatDate(state.formData.start));
                $('#modal-end-time').text(formatDate(state.formData.end));

                $('#booking-title').val('');
                $('#confirm-booking-btn').prop('disabled', true);

                $('#booking-modal').removeClass('hidden');

                setTimeout(() => {
                    $('#booking-modal-panel')
                        .removeClass('scale-95 opacity-0')
                        .addClass('scale-100 opacity-100');
                }, 10);
            }

            function closeModal() {
                $('#booking-modal-panel')
                    .removeClass('scale-100 opacity-100')
                    .addClass('scale-95 opacity-0');

                setTimeout(() => {
                    $('#booking-modal').addClass('hidden');
                }, 200);
            }

            $(document).on('click', '.modal-close, .modal-overlay', closeModal);
            $('#booking-modal-panel').on('click', function(e) {
                e.stopPropagation();
            });

            /* ================= RENDER ================= */

            function renderLabs() {
                const $container = $('#labs-list').length ? $('#labs-list') : $('#labs-grid');
                if (!$container.length) return;

                $container.empty();

                state.labs.forEach(lab => {
                    const isActive = state.selectedLab && state.selectedLab.id === lab.id;
                    const btnClass = isActive ?
                        'border-zinc-900 shadow-lg ring-1 ring-zinc-900' :
                        'border-zinc-200 hover:border-zinc-400 shadow-sm';

                    const html = `
                <button data-id="${lab.id}" class="lab-select-btn w-full text-left p-4 rounded-2xl border bg-white transition-all group ${btnClass}">
                    <div class="flex items-start justify-between mb-2">
                        <div class="p-2 rounded-lg" style="background-color:${lab.color}20;color:${lab.color}">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                        </div>
                        ${isActive ? '<i data-lucide="check-circle" class="w-5 h-5 text-zinc-900"></i>' : ''}
                    </div>
                    <h4 class="font-bold text-zinc-900">${lab.name}</h4>
                    <p class="text-xs text-zinc-500 mt-1 line-clamp-2">${lab.description}</p>
                    <div class="mt-3 flex items-center gap-3 text-[13px] text-zinc-600 uppercase tracking-tighter">
                        <span class="flex items-center gap-1">
                            <i data-lucide="users" class="w-3 h-3"></i>${lab.capacity}
                        </span>
                    </div>
                </button>
            `;
                    $container.append(html);
                });

                lucide.createIcons();
            }


            function renderUsersTable() {
                const $body = $('#users-table-body');
                if (!$body.length) return;

                $body.empty();

                state.users.forEach(u => {
                    const initials = u.name.split(' ').map(n => n[0]).join('');

                    const roleBadge = u.role === 'admin' ?
                        '<span class="px-2 py-0.5 bg-blue-100 text-blue-600 rounded-md text-[10px] font-bold">Administrator</span>' :
                        '<span class="px-2 py-0.5 bg-zinc-100 text-zinc-600 rounded-md text-[10px] font-bold">Student</span>';

                    const html = `
        <tr class="hover:bg-zinc-50/50 transition-colors">
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-zinc-100 rounded-xl flex items-center justify-center text-xs font-bold text-zinc-600">
                        ${initials}
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-zinc-900">${u.name}</span>
                        <span class="text-xs text-zinc-500 flex items-center gap-1">
                            <i data-lucide="mail" class="w-3 h-3"></i>
                            ${u.email}
                        </span>
                    </div>
                </div>
            </td>

            <td class="px-6 py-4 text-sm text-zinc-600">
                ${u.department}
            </td>

            <td class="px-6 py-4">
                ${roleBadge}
            </td>

            <td class="px-6 py-4">
                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-600 rounded-md text-[10px] font-bold">
                    Active
                </span>
            </td>

            <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                    <button class="p-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-200 transition">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                    </button>
                    <button class="p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </td>
        </tr>
        `;

                    $body.append(html);
                });

                lucide.createIcons();
            }


            function renderBookingsTable() {
                const $body = $('#bookings-table-body');
                if (!$body.length) return;

                $body.empty();

                state.bookings.forEach(b => {
                    const lab = state.labs.find(l => l.id === b.labId);
                    const initials = b.userName.split(' ').map(n => n[0]).join('');

                    const html = `
        <tr class="hover:bg-zinc-50/50 transition-colors">
            <td class="px-6 py-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-zinc-100 rounded-full flex items-center justify-center text-[10px] font-bold text-zinc-600">
                        ${initials}
                    </div>
                    <span class="text-sm font-medium text-zinc-900">${b.userName}</span>
                </div>
            </td>

            <td class="px-6 py-4">
                <span class="px-2 py-0.5 bg-zinc-100 rounded-md text-[10px] font-bold">
                    ${lab?.name ?? ''}
                </span>
            </td>

            <td class="px-6 py-4 text-sm text-zinc-600">
                ${b.title}
            </td>

            <td class="px-6 py-4">
                <div class="flex flex-col">
                    <span class="text-xs font-bold text-zinc-900">
                        ${new Date(b.start).toLocaleDateString()}
                    </span>
                    <span class="text-[10px] text-zinc-500">
                        ${new Date(b.start).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                    </span>
                </div>
            </td>

            <td class="px-6 py-4 text-right">
                <button data-id="${b.id}" 
                    class="delete-booking-btn p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </td>
        </tr>
        `;

                    $body.append(html);
                });

                lucide.createIcons();
            }

            function renderAdminLabs() {
                const $grid = $('#labs-grid');
                if (!$grid.length) return;

                $grid.empty();

                state.labs.forEach(lab => {
                    const html = `
        <div class="bg-white rounded-3xl border border-zinc-200 overflow-hidden shadow-sm group">

            <div class="h-40 relative">
                <img src="${lab.image}" 
                     class="w-full h-full object-cover" 
                     referrerpolicy="no-referrer">

                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white">
                    <h4 class="font-bold">${lab.name}</h4>
                    <span class="px-2 py-0.5 bg-emerald-500 text-white rounded-md text-[10px] font-bold">
                        Active
                    </span>
                </div>
            </div>

            <div class="p-5 space-y-4">
                <p class="text-xs text-zinc-500 line-clamp-2">
                    ${lab.description}
                </p>

                <div class="flex items-center justify-between text-xs font-bold text-zinc-900">
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="users" class="w-4 h-4 text-zinc-400"></i>
                        ${lab.capacity} Students
                    </span>

                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 rounded-full" style="background:${lab.color}"></div>
                        ${lab.color}
                    </div>
                </div>

                <div class="pt-4 border-t border-zinc-100 flex gap-2">
                    <button class="flex-1 text-xs py-2 bg-zinc-100 hover:bg-zinc-200 rounded-xl transition">
                        Edit Details
                    </button>
                    <button class="p-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 transition">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
        `;

                    $grid.append(html);
                });

                lucide.createIcons();
            }

            function updateStats() {
                $('#stat-bookings').text(state.bookings.length);
                $('#stat-labs').text(state.labs.length);
                $('#stat-users').text(state.users.length);

                const totalCapacity = state.labs.reduce((sum, l) => sum + l.capacity, 0);
                $('#stat-capacity').text(totalCapacity);
            }


            /* ================= NAVIGATION ================= */

            $('.view-btn').on('click', function() {
                const view = $(this).data('view');

                $('.view-btn').removeClass('bg-white text-zinc-900 shadow-sm')
                    .addClass('text-zinc-500');

                $(this).addClass('bg-white text-zinc-900 shadow-sm')
                    .removeClass('text-zinc-500');

                $('.tab-content').addClass('hidden');
                $(`#${view}-view`).removeClass('hidden');

                if (view === 'dashboard') {
                    if (!state.selectedLab) {
                        $('#calendar-empty').removeClass('hidden');
                        $('#calendar-container').addClass('hidden');
                    }
                }
                if (view === 'admin') {
                    renderUsersTable();
                    renderAdminLabs();
                    renderBookingsTable();
                    updateStats();
                    activateAdminTab('tab-bookings');
                }
            });

            function activateAdminTab(tabId) {

                // Reset semua tombol
                $('.admin-tab-btn')
                    .removeClass('text-zinc-900')
                    .addClass('text-zinc-400')
                    .find('.admin-underline')
                    .remove();

                // Aktifkan tombol terpilih
                const $activeBtn = $(`.admin-tab-btn[data-tab="${tabId}"]`);

                $activeBtn
                    .removeClass('text-zinc-400')
                    .addClass('text-zinc-900')
                    .append(`
            <span class="admin-underline absolute bottom-0 left-0 w-full h-[2px] bg-zinc-900 rounded-full transition-all duration-200"></span>
        `);

                // Animate content (React AnimatePresence style)
                $('.admin-tab-content')
                    .removeClass('opacity-100 scale-100')
                    .addClass('opacity-0 scale-[0.98]');

                setTimeout(() => {
                    $('.admin-tab-content').addClass('hidden');

                    const $target = $('#' + tabId);
                    $target.removeClass('hidden');

                    setTimeout(() => {
                        $target
                            .removeClass('opacity-0 scale-[0.98]')
                            .addClass('opacity-100 scale-100');
                    }, 20);

                }, 150);
            }
            // Click admin tab
            $(document).on('click', '.admin-tab-btn', function() {
                activateAdminTab($(this).data('tab'));
            });


            /* ================= DELETE BOOKING ================= */

            $(document).on('click', '.delete-booking-btn', function() {
                const id = $(this).data('id').toString();
                state.bookings = state.bookings.filter(b => b.id !== id);
                renderBookingsTable();
                updateStats();
            });


            /* ================= HELPERS ================= */

            function formatDate(str) {
                const d = new Date(str);
                return d.toLocaleDateString() + ' ' + d.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }


            /* ================= LOGIN ================= */


        });
    </script>
    @stack('js')
</body>

</html>
