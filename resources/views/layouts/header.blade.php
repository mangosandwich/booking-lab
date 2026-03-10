  <header
      class="sticky top-0 z-30 bg-white/80 backdrop-blur-md border-b border-zinc-200 px-6 py-4 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 shrink-0">
          <div class="w-10 h-10 bg-zinc-900 rounded-xl flex items-center justify-center">
              <i data-lucide="calendar" class="text-white w-5 h-5"></i>
          </div>

          <div class="sm:block">
              <h2 class="font-bold text-lg leading-tight text-zinc-900">LabBook</h2>
              <p class="text-xs text-zinc-500 font-medium uppercase tracking-wider">
                  Laboratory Management
              </p>
          </div>
      </div>

      <nav class="lg:flex items-center gap-1 bg-zinc-100 p-1 rounded-xl overflow-x-auto no-scrollbar max-w-2xl">
          <a href="{{ route('dashboard') }}" @class([
              'view-btn px-4 py-1.5 rounded-lg text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap',
              'bg-white text-zinc-900 shadow-sm' => request()->routeIs('dashboard'),
              'text-zinc-500 hover:text-zinc-900' => !request()->routeIs('dashboard'),
          ])>
              <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
              <span>Dashboard</span>
          </a>
          {{-- <button data-view="dashboard"
              class="view-btn px-4 py-1.5 rounded-lg text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap bg-white text-zinc-900 shadow-sm">
              <i data-lucide="calendar" class="w-4 h-4 shrink-0"></i> <span>Booking</span>
          </button> --}}
          @foreach (menus() as $category => $menus)
              @foreach ($menus as $mm)
                  @can('read ' . $mm->url)
                      @php
                          $url = $mm->subMenus->count() ? $mm->subMenus->first()->url : $mm->url;

                          $isActive = request()->is($mm->url . '*');
                      @endphp

                      <a href="{{ url($url) }}" @class([
                          'view-btn px-4 py-1.5 rounded-lg text-sm font-medium transition-all flex items-center gap-2 whitespace-nowrap',
                          'bg-white text-zinc-900 shadow-sm' => $isActive,
                          'text-zinc-500 hover:text-zinc-900' => !$isActive,
                      ])>
                          <i data-lucide="{{ $mm->icon }}" class="w-4 h-4"></i>
                          <span>{{ $mm->name }}</span>
                      </a>
                  @endcan
              @endforeach
          @endforeach
      </nav>

      <div class="flex items-center gap-2 sm:gap-4 shrink-0">
          
          <a href="{{ route('profile.edit') }}" class="md:flex items-center gap-3 px-3 py-1.5 bg-zinc-100 rounded-full">
              <div class="w-7 h-7 bg-zinc-300 rounded-full flex items-center justify-center overflow-hidden">
                  @if (auth()->user()->profile_photo_url ?? false)
                      <img src="{{ auth()->user()->profile_photo_url }}" alt="Profile"
                          class="w-full h-full object-cover">
                  @else
                      <i data-lucide="user" class="w-4 h-4 text-zinc-600"></i>
                  @endif
              </div>

              <div class="flex flex-col">
                  <span class="text-xs font-bold text-zinc-900 leading-none">
                      {{ auth()->user()->name }}
                  </span>
                  <span class="text-[10px] text-zinc-500 font-medium uppercase tracking-tighter">
                      {{ auth()->user()->email }}
                  </span>
              </div>
          </a>

          <button class="lg:hidden p-2 rounded-full hover:bg-zinc-100 transition">
              <i data-lucide="menu" class="w-5 h-5"></i>
          </button>

          <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="p-2 rounded-full hover:bg-zinc-100 hover:text-red-500 transition">
                  <i data-lucide="log-out" class="w-5 h-5"></i>
              </button>
          </form>

      </div>
  </header>
