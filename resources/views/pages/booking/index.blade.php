<x-master-layout>
    <div id="dashboard-view" class="tab-content grid grid-cols-1 lg:grid-cols-12 gap-8">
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

                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-6 shadow-sm">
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
    </div>
</x-master-layout>
