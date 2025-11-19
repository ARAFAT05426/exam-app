@php use Illuminate\Support\Str; @endphp

<aside
    class="w-full lg:w-1/4 xl:w-[17.5%] bg-bg-primary h-screen border-r-0.25 flex flex-col fixed lg:static top-0 left-0 z-20 transform transition-transform duration-300"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" x-cloak>
    <!-- Logo Header -->
    <div class="px-8 py-1.5 flex-between border-b-0.25">
        <x-common.application-logo href="{{ route('home') }}"
            class="w-12 sm:w-16 md:w-20 lg:w-24 xl:w-28 h-auto text-primary" />

        <!-- Close button visible only below lg -->
        <button class="lg:hidden" @click="sidebarOpen = false" aria-label="Close sidebar">
            <svg class="size-6" viewBox="0 0 24 24" fill="none">
                <path d="M14.5 9.5L9.5 14.5M9.5 9.5L14.5 14.5" stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round"></path>
                <path
                    d="M7 3.34C8.47 2.49 10.18 2 12 2C17.52 2 22 6.48 22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 10.18 2.49 8.47 3.34 7"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-0.5 mt-0.5 space-y-1.5" x-data="{ open: {} }">
        @foreach ($sections as $sectionIndex => $section)
            @if (!empty($section['title']))
                <div class="flex-center text-muted-foreground">
                    <hr class="w-full border-dashed">
                    <span class="h7 font-montserrat px-1.5 whitespace-nowrap">{{ $section['title'] }}</span>
                    <hr class="w-full border-dashed">
                </div>
            @endif

            <ul class="mt-1.5 tracking-wider space-y-1">
                @foreach ($section['items'] as $itemIndex => $item)
                    @php
                        $key = $sectionIndex . '-' . $itemIndex;
                        $has_subLinks = !empty($item['subLinks']);
                        $current = request()->url();
                        $active = false;

                        if ($has_subLinks) {
                            $active = collect($item['subLinks'])->contains(
                                fn($sub) => Str::startsWith($current, $sub['path']),
                            );
                        } elseif (!empty($item['path'])) {
                            // Exact match for Dashboard
                            $active =
                                $item['active_pattern'] === 'admin'
                                    ? $current === $item['path'] // exact match
                                    : Str::startsWith($current, $item['path']); // default behavior
                        }
                    @endphp

                    <li>
                        @if ($has_subLinks)
                            <!-- Dropdown Item -->
                            <div @click="open['{{ $key }}'] = !open['{{ $key }}']"
                                class="flex items-center justify-between px-5 md:px-6 py-2.5 md:py-3.5 text-sm cursor-pointer hover:bg-primary/25 hover:text-primary transition-all duration-500
                                        {{ $active ? 'bg-primary/10 text-primary font-semibold border-l-[0.375rem] border-primary' : '' }}">
                                <div class="flex items-center gap-1.5">
                                    @if (!empty($item['icon']))
                                        <span class="-mt-0.5">{!! $item['icon'] !!}</span>
                                    @endif
                                    <span>{{ $item['label'] }}</span>
                                    @if (!empty($item['badge']))
                                        <span class="ml-1 text-xs bg-primary/25 text-primary rounded-full px-2">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </div>
                                <svg :class="{ 'rotate-90': open['{{ $key }}'] || {{ $active ? 'true' : 'false' }} }"
                                    class="size-3.5 transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>

                            <!-- Sub-links -->
                            <ul x-show="open['{{ $key }}'] || {{ $active ? 'true' : 'false' }}" x-transition
                                class="ml-8 pt-3.5 text-sm space-y-2.5 border-l-0.25 border-dashed">
                                @foreach ($item['subLinks'] as $sub)
                                    @php
                                        $is_sub_active = Str::startsWith($current, $sub['path']);
                                    @endphp
                                    <li>
                                        <a href="{{ $sub['path'] }}"
                                            class="relative flex items-center gap-2.5 pl-3.5 before:-mt-0.5 before:absolute before:inset-y-1/2 before:left-0 before:h-px before:w-3 before:border-t before:border-dashed transition-all duration-500
                                                {{ $is_sub_active ? 'text-primary font-medium' : '' }}">
                                            <span
                                                class="hover:text-primary/50 transition-all">{{ $sub['label'] }}</span>
                                            @if (!empty($sub['badge']))
                                                <span
                                                    class="text-xs bg-primary/10 text-primary rounded-full px-2 py-0.5">
                                                    {{ $sub['badge'] }}
                                                </span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <!-- Simple link item -->
                            <a href="{{ $item['path'] ?? '#' }}"
                                class="flex items-center justify-between px-5 md:px-6 py-2.5 md:py-3.5 text-sm hover:bg-primary/25 hover:text-primary transition-all duration-500
                                    {{ $active ? 'bg-primary/10 text-primary font-semibold border-l-[0.375rem] border-primary' : '' }}">
                                <div class="flex items-center gap-1.5">
                                    @if (!empty($item['icon']))
                                        <span class="-mt-0.5">{!! $item['icon'] !!}</span>
                                    @endif
                                    <span>{{ $item['label'] }}</span>
                                </div>
                                @if (!empty($item['badge']))
                                    <span class="ml-2 text-xs bg-primary/25 text-primary rounded-full px-2 py-0.5">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="sticky inset-x-0 bottom-0 border-t-0.25">
        @csrf
        <button type="submit"
            class="px-5 py-3.5 flex items-center gap-2.5 rounded-xs hover:bg-red-500 hover:text-white text-red-600 w-full text-left">
            <!-- Optional logout icon -->
            <span class="-mt-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                </svg>
            </span>
            <span>Logout</span>
        </button>
    </form>
</aside>
