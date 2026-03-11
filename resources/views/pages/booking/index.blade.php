<x-master-layout>
    <div id="dashboard-view" class="tab-content grid grid-cols-1 lg:grid-cols-12 gap-8">
        <aside class="lg:col-span-3 space-y-6">
            <h3 class="text-sm font-bold text-zinc-400 uppercase tracking-widest mb-4">Available Labs</h3>
            <div id="labs-list" class="space-y-3">
            </div>

            <div class="p-5 bg-zinc-900 rounded-3xl text-white relative overflow-hidden">
                <div class="relative z-10">
                    <h4 class="font-bold mb-2 text-sm">Need Help?</h4>
                    <p class="text-[10px] text-zinc-400 mb-4">Contact the lab technician for special equipment requests.
                    </p>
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
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-6 shadow-sm">
                        <i data-lucide="alert-circle" class="w-10 h-10 text-zinc-300"></i>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900">No Lab Selected</h3>
                    <p class="text-zinc-500 max-w-xs mt-2">Please select a laboratory from the sidebar to view its
                        schedule and make a booking.</p>
                </div>
            </div>

            <div id="calendar-container"
                class="hidden h-full p-6 bg-white rounded-3xl border border-zinc-200 min-h-[600px]">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 id="selected-lab-name" class="text-xl font-bold"></h2>
                        <p class="text-zinc-500 text-sm">Select a time slot to book this laboratory</p>
                    </div>
                    <span id="availability-badge"
                        class="hidden px-2 py-0.5 rounded-full text-[10px] font-bold uppercase">
                        Available Today
                    </span>
                </div>
                <div id="calendar" class="flex-1"></div>
            </div>
        </section>
    </div>

    <div id="booking-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-zinc-900/40 backdrop-blur-sm modal-overlay"></div>

        <div id="booking-modal-panel"
            class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden transform scale-95 opacity-0 transition-all duration-200">
            <div class="p-6 border-b border-zinc-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-zinc-900">Book Laboratory</h3>
                <button class="p-2 hover:bg-zinc-100 rounded-full transition modal-close">
                    <i data-lucide="x" class="w-5 h-5 text-zinc-400"></i>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div class="p-4 bg-zinc-50 rounded-2xl border border-zinc-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl overflow-hidden">
                        <img id="modal-lab-image" src="" class="w-full h-full object-cover"
                            referrerpolicy="no-referrer">
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Selected Lab</p>
                        <p id="modal-lab-name" class="font-bold text-zinc-900"></p>
                    </div>
                </div>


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
                <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 flex items-start gap-3">
                    <div class="flex items-center h-5">
                        <input type="checkbox" id="confirmation-check"
                            class="w-5 h-5 text-emerald-600 bg-white border-zinc-300 rounded-lg focus:ring-emerald-500 cursor-pointer">
                    </div>
                    <label for="confirmation-check" class="text-sm text-emerald-900 font-medium cursor-pointer">
                        Saya bersedia hadir tepat waktu dan mematuhi aturan laboratorium.
                    </label>
                </div>


                <div class="pt-4 flex gap-3">
                    <button
                        class="flex-1 bg-zinc-100 text-zinc-700 py-2.5 rounded-xl font-medium hover:bg-zinc-200 transition modal-close">Cancel</button>
                    <button id="confirm-booking-btn"
                        class="flex-1 bg-zinc-900 text-white py-2.5 rounded-xl font-bold hover:bg-zinc-800 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>Confirm Booking</button>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            $(document).ready(function() {
                let state = {
                    selectedLab: null,
                    calendar: null,
                    labs: @json($activeLabs ?? []),
                    bookings: @json($existingBookings ?? []),
                    formData: {
                        title: '',
                        start: '',
                        end: ''
                    }
                };

                function init() {
                    renderLabs();
                }
                init();

                function renderLabs() {
                    const $container = $('#labs-list');
                    if (!$container.length) return;
                    $container.empty();
                    const currentUserId = "{{ auth()->id() }}";

                    state.labs.forEach(lab => {
                        const isActive = state.selectedLab && state.selectedLab.id === lab.id;
                        const approvedBookingsCount = state.bookings.filter(b =>
                            b.schedule_id == lab.id && b.status === 'approved'
                        ).length;

                        const hasBooked = state.bookings.some(b =>
                            b.schedule_id == lab.id && b.user_id == currentUserId
                        );

                        const isFull = approvedBookingsCount >= Number(lab.capacity);

                        const isDisabled = isFull || hasBooked;

                        const color = lab.laboratory ? lab.laboratory.theme_color : '#3b82f6';
                        const location = lab.laboratory ? lab.laboratory.location : 'N/A';
                        const description = lab.laboratory ? lab.laboratory.description : 'No description';
                        const name = lab.laboratory ? lab.laboratory.name : 'No name';

                        const disabledClass = isDisabled ?
                            'opacity-60 cursor-not-allowed bg-zinc-50 grayscale' : 'bg-white';
                        const btnClass = isActive ? 'border-zinc-900 shadow-lg ring-1 ring-zinc-900' :
                            `border-zinc-200 ${!isDisabled ? 'hover:border-zinc-400 shadow-sm' : ''}`;

                        const html = `
            <button data-id="${lab.id}" ${isDisabled ? 'disabled' : ''} class="lab-select-btn w-full text-left p-4 rounded-2xl border transition-all group ${btnClass} ${disabledClass}">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="p-2 rounded-lg" style="background-color:${isDisabled ? '#e4e4e7' : color + '20'}; color:${isDisabled ? '#71717a' : color}">
                            <i data-lucide="${isDisabled ? 'lock-keyhole' : 'map-pin'}" class="w-4 h-4"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] mt-1 text-zinc-400 uppercase font-bold tracking-wider">${name}</span>
                            <span class="text-[10px] text-zinc-400 uppercase font-bold tracking-wider">${location}</span>
                        </div>
                    </div>
                    ${hasBooked ? 
                        `<span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-blue-100 text-blue-600 border border-blue-200">Booked</span>` : 
                        (isFull ? `<span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase bg-red-100 text-red-600 border border-red-200">Full</span>` : 
                        (isActive ? `<i data-lucide="check-circle" class="w-5 h-5" style="color: ${color}90"></i>` : ''))
                    }
                </div>
                <h4 class="font-bold text-zinc-900">${lab.name}</h4>
                <p class="text-xs text-zinc-500 mt-0 line-clamp-2">${lab.description}</p>
                <div class="mt-3 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[11px] font-bold ${isDisabled ? 'text-zinc-400' : 'text-zinc-600'}">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <span>${approvedBookingsCount} / ${lab.capacity}</span>
                    </div>
                    ${hasBooked ? '<span class="text-[9px] text-blue-500 font-black uppercase tracking-tighter">Limited 1 Session</span>' : 
                      (isFull ? '<span class="text-[9px] text-red-500 font-black uppercase tracking-tighter">Disabled</span>' : '')}
                </div>
            </button>`;
                        $container.append(html);
                    });
                    lucide.createIcons();
                }

                function openBookingModal() {
                    const labImage = state.selectedLab.laboratory ? state.selectedLab.laboratory.image : '';
                    $('#modal-lab-image').attr('src', labImage);
                    $('#modal-lab-name').text(state.selectedLab.name);

                    const start = new Date(state.formData.start);
                    const end = new Date(state.formData.end);
                    $('#modal-start-time').text(start.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    }));
                    $('#modal-end-time').text(end.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    }));

                    $('#confirmation-check').prop('checked', false);
                    $('#confirm-booking-btn').prop('disabled', true);

                    $('#booking-modal').removeClass('hidden').addClass('flex');
                    setTimeout(() => {
                        $('#booking-modal-panel').removeClass('scale-95 opacity-0').addClass(
                            'scale-100 opacity-100');
                    }, 50);
                }

                function closeModal() {
                    $('#booking-modal-panel').removeClass('scale-100 opacity-100').addClass('scale-95 opacity-0');
                    setTimeout(() => {
                        $('#booking-modal').addClass('hidden').removeClass('flex');
                    }, 200);
                }

                $(document).on('click', '.lab-select-btn', function() {
                    const labId = $(this).data('id');
                    state.selectedLab = state.labs.find(l => l.id == labId);
                    renderLabs();
                    initCalendar();
                });

                function initCalendar() {
                    if (!state.selectedLab) return;

                    $('#calendar-empty').addClass('hidden');
                    $('#calendar-container').removeClass('hidden');
                    $('#selected-lab-name').text(state.selectedLab.name);

                    if (state.calendar) {
                        state.calendar.destroy();
                    }

                    const calendarEl = document.getElementById('calendar');
                    const limitStart = state.selectedLab.start_datetime.replace(' ', 'T').split('.')[0];
                    const limitEnd = state.selectedLab.end_datetime.replace(' ', 'T').split('.')[0];
                    const themeColor = state.selectedLab.laboratory ? state.selectedLab.laboratory.theme_color :
                        '#3b82f6';

                    const localNow = new Date();
                    const todayString = localNow.toLocaleDateString('en-CA');
                    const labStartDay = state.selectedLab.start_datetime.substring(0, 10);
                    const labEndDay = state.selectedLab.end_datetime.substring(0, 10);

                    const $badge = $('#availability-badge');
                    $badge.removeClass(
                        'bg-emerald-50 text-emerald-700 border-emerald-100 bg-zinc-100 text-zinc-500 border-zinc-200 hidden'
                    );

                    if (todayString >= labStartDay && todayString <= labEndDay) {
                        $badge.addClass('bg-emerald-50 text-emerald-700 border-emerald-100').text('Available Today');
                    } else {
                        $badge.addClass('bg-zinc-100 text-zinc-500 border-zinc-200').text('Upcoming Schedule');
                    }

                    state.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'timeGridWeek',
                        timeZone: 'UTC',
                        nowIndicator: false,
                        initialDate: limitStart.split('T')[0],
                        slotMinTime: '07:00:00',
                        slotMaxTime: '22:00:00',
                        allDaySlot: false,
                        selectable: true,

                        selectAllow: function(selectInfo) {
                            const startStr = selectInfo.startStr.split('+')[0];
                            const endStr = selectInfo.endStr.split('+')[0];
                            return startStr >= limitStart && endStr <= limitEnd;
                        },

                        events: [{
                                id: 'availableRange',
                                start: limitStart,
                                end: limitEnd,
                                display: 'background',
                                backgroundColor: themeColor + '40',
                            },
                            ...state.bookings.filter(b => b.schedule_id == state.selectedLab.id).map(b => ({
                                ...b,
                                start: b.start_time ? b.start_time.replace(' ', 'T').split('.')[0] :
                                    null,
                                end: b.end_time ? b.end_time.replace(' ', 'T').split('.')[0] : null,
                                backgroundColor: themeColor,
                                borderColor: themeColor,
                                title: 'Booked'
                            }))
                        ],

                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'timeGridWeek,timeGridDay'
                        },

                        select: function(info) {
                            state.formData = {
                                start: info.startStr,
                                end: info.endStr
                            };
                            openBookingModal();
                        },
                    });

                    state.calendar.render();
                }

                $('#confirm-booking-btn').on('click', function() {
                    const $btn = $(this);
                    if (!$('#confirmation-check').is(':checked')) return;
                    const title = $('#confirmation-check').val();
                    if (!title) return;

                    $btn.prop('disabled', true).text('Processing...');
                    $.ajax({
                        url: "{{ route('booking-labs.booking-student.store') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            schedule_id: state.selectedLab.id,
                            title: title,
                            is_submitted: 1,
                            user_id: "{{ auth()->id() }}",
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Booking created successfully!',
                                icon: 'success',
                                confirmButtonColor: '#18181b'
                            }).then(() => {
                                window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire('Error', xhr.responseJSON?.message || 'Failed', 'error');
                            $btn.prop('disabled', false).text('Confirm Booking');
                        }
                    });
                });

                $(document).on('change', '#confirmation-check', function() {
                    const isChecked = $(this).is(':checked');
                    $('#confirm-booking-btn').prop('disabled', !isChecked);
                });

                $(document).on('click', '.modal-close, .modal-overlay', closeModal);
                $('#booking-modal-panel').on('click', function(e) {
                    e.stopPropagation();
                });
            });
        </script>
    @endpush
</x-master-layout>
