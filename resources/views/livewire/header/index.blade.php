<?php
use Livewire\Volt\Component;
use App\Models\ProductBrand;

new class extends Component {
    public array $items = [];
    public array $brands = [];

    public function mount(): void
    {
        $this->items = [['name' => 'Home', 'url' => route('home')], ['name' => 'About Us', 'url' => route('about')], ['name' => 'Contact', 'url' => route('contact')]];

        $this->brands = ProductBrand::active()
            ->ordered()
            ->get()
            ->map(function ($brand) {
                $series = $brand->series;
                if (is_string($series)) {
                    $series = json_decode($series, true) ?? [];
                } elseif (!is_array($series)) {
                    $series = [];
                }

                return [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'slug' => $brand->slug,
                    'logo' => $brand->logo,
                    'series' => $series,
                    'url' => route('products.index', ['brand' => $brand->id]),
                ];
            })
            ->toArray();
    }

    private function currentRoute(string $url): bool
    {
        return request()->url() === $url;
    }
};
?>

<div x-data="{
    fixed: false,
    mobileOpen: false
}" x-init="window.addEventListener('scroll', () => {
    fixed = window.scrollY > 250;
});" @resize.window="if (window.innerWidth >= 768) mobileOpen = false">

    <livewire:header.partial.top />

    <!-- Main Header -->
    <header :class="fixed ? 'fixed top-0 inset-x-0 bg-white z-50 animate-fade-in-down shadow-lg' : 'relative'"
        class="transition-all duration-300">

        <!-- Middle Bar - Hide when fixed -->
        <div :class="fixed ? 'hidden' : 'block'" class="bg-dark text-white transition-all duration-300">
            <div class="container py-2.5">
                <div class="flex items-center justify-between gap-3 lg:gap-5">
                    <!-- Mobile Menu Toggle -->
                    <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2" aria-label="Toggle Navigation Menu">
                        <!-- Hamburger -->
                        <svg x-show="!mobileOpen" class="w-6 h-6 transition-transform duration-200" viewBox="0 0 24 24"
                            fill="none">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                        <!-- Close -->
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6 transition-transform duration-200"
                            viewBox="0 0 24 24" fill="none">
                            <path d="M6 6l12 12M6 18L18 6" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </button>

                    <!-- Logo -->
                    <div class="flex-shrink-0 mx-auto md:mx-0">
                        <x-common.application-logo href="{{ route('home') }}"
                            class="w-12 sm:w-14 md:w-16 lg:w-20 xl:w-24 h-auto text-primary" />
                    </div>

                    <!-- Desktop Search -->
                    <div class="hidden lg:flex flex-1 max-w-xl mx-2.5 lg:mx-5">
                        <div @click="$store.search.openSearch()"
                            class="relative w-full flex items-center bg-light text-dark border-0.25 rounded">
                            <input class="w-full px-4 py-3 bg-transparent border-none outline-none focus:ring-0"
                                placeholder="Search products..." />

                            <button type="submit" class="px-3 border-l-0.25 hover:text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="flex items-center gap-1.5 md:gap-2.5 lg:gap-5">
                        <!-- Mobile Search -->
                        <div class="flex items-center lg:hidden">
                            <button @click="$store.search.openSearch()" class="hover:text-primary">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M21 21L16.65 16.65M11 6C13.7614 6 16 8.23858 16 11M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Account -->
                        @guest
                            <a href="{{ route('login') }}"
                                class="hidden lg:flex items-center gap-2 px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all duration-300 hover:shadow-lg group backdrop-blur-sm"
                                aria-label="Login to Account">
                                <div class="relative">
                                    <div
                                        class="w-8 h-8 md:w-10 md:h-10 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-white/15 transition-colors">
                                        <svg class="w-4 h-4 md:w-5 md:h-5 text-white/90" viewBox="0 0 24 24" fill="none">
                                            <path d="M15 3H19C20.1 3 21 3.9 21 5V19C21 20.1 20.1 21 19 21H15"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M10 17L15 12L10 7" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M15 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <div
                                        class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-green-400 rounded-full border border-white/20 animate-pulse">
                                    </div>
                                </div>
                                <div class="text-left">
                                    <h6
                                        class="text-sm font-semibold text-white group-hover:text-white/90 transition-colors">
                                        Account
                                    </h6>
                                    <p class="text-xs text-white/70 group-hover:text-white/80 transition-colors">
                                        Login
                                    </p>
                                </div>
                                <svg class="w-3 h-3 text-white/50 group-hover:text-white/70 group-hover:translate-x-0.5 transition-all ml-1"
                                    viewBox="0 0 24 24" fill="none">
                                    <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('dashboard.index') }}"
                                class="hidden lg:flex items-center gap-2 px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 hover:border-white/20 transition-all duration-300 hover:shadow-lg group backdrop-blur-sm"
                                aria-label="Go to Dashboard">
                                <div class="relative">
                                    <div
                                        class="w-8 h-8 md:w-10 md:h-10 bg-white/10 rounded-full flex items-center justify-center group-hover:bg-white/15 transition-colors">
                                        <svg class="w-4 h-4 md:w-5 md:h-5 text-white/90" viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="6" r="4" stroke="currentColor"
                                                stroke-width="1.5" />
                                            <path
                                                d="M15 20.6C14.1 20.9 13.1 21 12 21C8.1 21 5 19.2 5 17C5 14.8 8.1 13 12 13C15.9 13 19 14.8 19 17C19 17.3 18.9 17.7 18.8 18"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <div
                                        class="absolute -top-0.5 -right-0.5 w-2.5 h-2.5 bg-primary rounded-full border border-white/20">
                                        <div class="w-full h-full bg-primary rounded-full animate-ping opacity-75"></div>
                                    </div>
                                </div>
                                <div class="text-left flex-1">
                                    <h6
                                        class="text-sm font-semibold text-white group-hover:text-white/90 transition-colors">
                                        Dashboard
                                    </h6>
                                    <p class="text-xs text-white/70 group-hover:text-white/80 transition-colors">
                                        Hi, {{ Str::limit(auth()->user()->name, 12, '...') }}
                                    </p>
                                </div>
                                <svg class="w-3 h-3 text-white/50 group-hover:text-white/70 group-hover:translate-x-0.5 transition-all ml-1"
                                    viewBox="0 0 24 24" fill="none">
                                    <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        @endguest

                        <!-- Cart / Counter -->
                        <div class="flex-shrink-0">
                            <livewire:count />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Navigation - Show when fixed AND on mobile -->
        <!-- Mobile Menu Toggle for Fixed State -->
        <div x-show="fixed" class="md:hidden bg-white border-b">
            <div class="container py-3">
                <div class="flex items-center justify-between">
                    <!-- Mobile Menu Toggle -->
                    <button @click="mobileOpen = !mobileOpen" class="p-2" aria-label="Toggle Navigation Menu">
                        <svg x-show="!mobileOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                            <path d="M6 6l12 12M6 18L18 6" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </button>

                    <!-- Compact Logo -->
                    <div class="flex-shrink-0">
                        <x-common.application-logo href="{{ route('home') }}" class="w-8 h-auto text-primary" />
                    </div>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-2">
                        <button @click="$store.search.openSearch()" class="p-2" aria-label="Search">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                        <div class="flex-shrink-0">
                            <livewire:count />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop Navigation - Always visible on desktop, show when fixed -->
        <nav class="hidden md:block bg-white border-b" :class="fixed ? 'border-gray-200' : ''">
            <div class="container py-3.5">
                <div class="flex items-center justify-between">
                    <!-- Main Navigation -->
                    <div class="flex items-center gap-3.5 md:gap-5 lg:gap-8" :class="fixed ? 'flex-1' : ''">
                        @foreach ($items as $index => $item)
                            <a href="{{ $item['url'] }}"
                                class="hover:text-primary font-medium transition-colors duration-200 lg:text-base {{ $this->currentRoute($item['url']) ? 'text-primary' : '' }}">
                                {{ $item['name'] }}
                            </a>

                            @if ($index === 0 && count($brands) > 0)
                                <div class="relative group">
                                    <button
                                        class="flex items-center space-x-1 hover:text-primary font-medium transition-colors duration-200 lg:text-base">
                                        <span>Used Laptop</span>
                                        <svg class="w-3 h-3 lg:w-4 lg:h-4 transition-transform duration-200 group-hover:rotate-180"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>

                                    <!-- Invisible bridge to maintain hover -->
                                    <div class="absolute left-0 top-full w-full h-6"></div>

                                    <!-- Dropdown Menu -->
                                    <div
                                        class="absolute left-0 top-full mt-6 w-56 lg:w-64 bg-light rounded-xs border-0.25 py-0.5 opacity-0 scale-75 invisible z-50 group-hover:opacity-100 group-hover:scale-100 group-hover:visible transition-all duration-300 ease-out">

                                        @foreach ($brands as $brand)
                                            <div class="relative group/brand">
                                                <a href="{{ $brand['url'] }}"
                                                    class="flex items-center justify-between px-3.5 py-1.5 hover:bg-gray-50 transition-colors duration-150">
                                                    <div class="flex items-center gap-2.5 flex-1 min-w-0">
                                                        @if ($brand['logo'])
                                                            <img src="{{ Storage::url($brand['logo']) }}"
                                                                alt="{{ $brand['name'] }}"
                                                                class="w-auto h-4 object-contain flex-shrink-0">
                                                        @endif
                                                        <span class="font-medium truncate">{{ $brand['name'] }}</span>
                                                    </div>

                                                    @if (is_array($brand['series']) && count($brand['series']) > 0)
                                                        <svg class="w-3 h-3 flex-shrink-0" fill="none"
                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                        </svg>
                                                    @endif
                                                </a>

                                                <!-- Series Submenu -->
                                                @if (is_array($brand['series']) && count($brand['series']) > 0)
                                                    <!-- Invisible bridge for submenu -->
                                                    <div class="absolute left-full top-0 w-1 h-full z-40"></div>

                                                    <div
                                                        class="absolute left-full top-0 ml-1 w-48 lg:w-56 bg-light rounded-xs border-0.25 py-1.5 z-50
                            opacity-0 scale-75 invisible group-hover/brand:opacity-100 group-hover/brand:scale-100 group-hover/brand:visible
                            transition-all duration-100 ease-out">

                                                        @foreach ($brand['series'] as $series)
                                                            @php
                                                                $seriesSlug = strtolower(str_replace(' ', '', $series));
                                                            @endphp
                                                            <a href="{{ route('products.index', ['series' => $seriesSlug]) }}"
                                                                class="block px-3.5 py-1 hover:bg-gray-50 transition-colors duration-150 truncate">
                                                                {{ $series }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Right Section - Search + Support when fixed -->
                    <div class="flex items-center gap-3 lg:gap-4">
                        <!-- Search Icon (only visible when fixed/scrolled) -->
                        <div x-show="fixed" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-75"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-75" class="flex-shrink-0">
                            <button @click="$store.search.openSearch()"
                                class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200 hover:text-primary"
                                aria-label="Search">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>

                        <!-- Support Section -->
                        <div class="flex items-center space-x-2 lg:space-x-3">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 lg:w-8 lg:h-8 text-primary" fill="currentColor"
                                    viewBox="0 0 448 448">
                                    <path
                                        d="M384,172.4C384,83.6,312.4,12,224,12S64,83.6,64,172c0,0,0,0,0,0.4C28.4,174.4,0,204,0,240v8c0,37.6,30.4,68,68,68h3.6 l28.4,45.2c20,32,54,50.8,91.6,50.8h5.6c3.6,13.6,16,24,30.8,24c17.6,0,32-14.4,32-32c0-17.6-14.4-32-32-32 c-14.8,0-27.2,10.4-30.8,24h-5.6c-32,0-61.2-16.4-78-43.6L90.4,316H96c8.8,0,16-7.2,16-16V188c0-8.8-7.2-16-16-16H80 c0-79.6,64.4-144,144-144s144,64.4,144,144h-16c-8.8,0-16,7.2-16,16v112c0,8.8,7.2,16,16,16h28c37.6,0,68-30.4,68-68v-8 C448,204,419.6,174.4,384,172.4z M228,388c8.8,0,16,7.2,16,16s-7.2,16-16,16s-16-7.2-16-16S219.2,388,228,388z M96,188v112H68 c-28.8,0-52-23.2-52-52v-8c0-28.8,23.2-52,52-52H96z M432,248c0,28.8-23.2,52-52,52h-28V188h28c28.8,0,52,23.2,52,52V248z">
                                    </path>
                                    <path
                                        d="M290.4,72.4c-0.8-0.4-2-1.2-3.2-2c-1.2-0.8-2.4-1.6-3.2-2c-3.6-2.4-8.8-1.2-10.8,2.8S272,79.6,276,82 c0.8,0.4,2,1.2,3.2,2s2.4,1.6,3.6,2c1.2,0.8,2.8,1.2,4,1.2c2.8,0,5.2-1.2,6.8-4C295.6,79.6,294.4,74.8,290.4,72.4z">
                                    </path>
                                    <path
                                        d="M224,52c-34,0-66,14.8-88,40.4c-2.8,3.2-2.4,8.4,0.8,11.2c1.6,1.2,3.2,2,5.2,2c2.4,0,4.4-0.8,6-2.8 c19.2-22,46.8-34.8,76-34.8c7.2,0,14.4,0.8,21.6,2.4c4.4,0.8,8.4-2,9.6-6s-2-8.4-6-9.6C240.8,52.8,232.4,52,224,52z">
                                    </path>
                                </svg>
                            </div>
                            <a href="tel:{{ $site_setting->phone ?? '' }}"
                                class="flex flex-col hover:text-primary transition-colors duration-200">
                                <span class="font-semibold lg:text-base">24/7 Support</span>
                                <span
                                    class="text-xs lg opacity-75 truncate max-w-20 lg:max-w-none">{{ $site_setting->phone ?? '' }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2.5" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2.5"
            class="absolute inset-x-0 top-full md:hidden px-3.5 bg-light border-t-0.25 shadow-lg z-50"
            style="display: none;">
            <livewire:header.partial.mobile-menu />
        </div>
    </header>

    <hr class="hidden md:block">
</div>
