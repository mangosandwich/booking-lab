<x-master-layout>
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
</x-master-layout>
