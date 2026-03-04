<div class="relative mb-6 border-b border-zinc-200">
    <div class="flex items-center gap-10">
        @php
            $currentParent = request()->segment(1);
        @endphp

        @foreach (menus() as $category => $menus)
            @foreach ($menus as $mm)
                @if ($mm->url === $currentParent && $mm->subMenus->count())
                    <div class="flex items-center gap-4 border-b border-zinc-200">

                        @foreach ($mm->subMenus as $sm)
                            @can('read ' . $sm->url)
                                @php
                                    $isSubActive = request()->is($sm->url . '*');
                                @endphp

                                <a href="{{ url($sm->url) }}"
                                    class="relative flex items-center gap-2 px-4 py-3 text-sm font-bold transition-all
                           {{ $isSubActive ? 'text-zinc-900' : 'text-zinc-400 hover:text-zinc-600' }}">

                                    <i data-lucide="{{ $sm->icon }}" class="w-4 h-4"></i>
                                    <span>{{ $sm->name }}</span>

                                    @if ($isSubActive)
                                        <span class="absolute bottom-0 left-0 right-0 h-0.5 bg-zinc-900"></span>
                                    @endif
                                </a>
                            @endcan
                        @endforeach

                    </div>
                @endif
            @endforeach
        @endforeach
    </div>
</div>
