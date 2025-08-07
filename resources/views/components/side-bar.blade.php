@php use Illuminate\Support\Str; @endphp

<aside class="w-[17.5%] bg-light h-screen border-r flex flex-col" x-data="{ open: {} }">
    <!-- Logo Header -->
    <div class="px-8 py-1.5 border-b-0.25">
        <x-common.application-logo href="{{ route('home') }}" class="max-w-16 h-auto text-primary" />
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-0.5 mt-0.5 space-y-1.5">
        @foreach ($sections as $sectionIndex => $section)
            @if (!empty($section['title']))
                <div class="flex-center text-muted-foreground">
                    <hr class="w-full border-dashed">
                    <span class="h7 font-playfair px-1.5 whitespace-nowrap">{{ $section['title'] }}</span>
                    <hr class="w-full border-dashed">
                </div>
            @endif

            <ul class="mt-1.5 tracking-wider space-y-1">
                @foreach ($section['items'] as $itemIndex => $item)
                    @php
                        $uniqueKey = $sectionIndex . '-' . $itemIndex;
                        $hasSubLinks = !empty($item['subLinks']);
                        $currentUrl = request()->url();
                        $isActive = false;

                        if ($hasSubLinks) {
                            $isActive = collect($item['subLinks'])->contains(
                                fn($sub) => Str::startsWith($currentUrl, $sub['path']),
                            );
                        } elseif (!empty($item['path'])) {
                            $isActive = Str::startsWith($currentUrl, $item['path']);
                        }
                    @endphp

                    <li>
                        @if ($hasSubLinks)
                            <!-- Dropdown Item -->
                            <div @click="open['{{ $uniqueKey }}'] = !open['{{ $uniqueKey }}']"
                                class="flex items-center justify-between px-5 md:px-6 py-2.5 md:py-3.5 text-sm cursor-pointer hover:bg-primary/20 transition-all duration-500
                                    {{ $isActive ? 'bg-primary/10 text-primary font-semibold border-l-[0.375rem] border-primary' : '' }}">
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
                                <svg :class="{ 'rotate-90': open['{{ $uniqueKey }}'] || {{ $isActive ? 'true' : 'false' }} }"
                                    class="size-3.5 transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>

                            <!-- Sub-links -->
                            <ul x-show="open['{{ $uniqueKey }}'] || {{ $isActive ? 'true' : 'false' }}" x-transition
                                class="ml-8 pt-3.5 text-sm space-y-2.5 border-l-0.25 border-dashed">
                                @foreach ($item['subLinks'] as $sub)
                                    @php
                                        $isSubActive = Str::startsWith($currentUrl, $sub['path']);
                                    @endphp
                                    <li>
                                        <a href="{{ $sub['path'] }}"
                                            class="relative flex items-center gap-2.5 pl-3.5 before:-mt-0.5 before:absolute before:inset-y-1/2 before:left-0 before:h-px before:w-3 before:border-t before:border-dashed transition-all duration-500
                                            {{ $isSubActive ? 'text-primary font-medium' : '' }}">
                                            <span>{{ $sub['label'] }}</span>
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
                                class="flex items-center justify-between px-5 md:px-6 py-2.5 md:py-3.5 text-sm hover:bg-primary/20 transition-all duration-500
                                {{ $isActive ? 'bg-primary/10 text-primary font-semibold border-l-[0.375rem] border-primary' : '' }}">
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
</aside>
