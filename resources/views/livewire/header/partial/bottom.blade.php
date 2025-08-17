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
                // Ensure series is always an array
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

    private function isCurrentRoute(string $url): bool
    {
        return request()->url() === $url;
    }
};
?>

<nav class="hidden md:block">
    <div class="container py-3.5">
        <div class="hidden md:flex items-center justify-between">
            <!-- Main Navigation -->
            <div class="flex items-center gap-8">
                @foreach ($items as $index => $item)
                    <a href="{{ $item['url'] }}"
                        class="hover:text-primary font-medium transition-colors duration-200 {{ $this->isCurrentRoute($item['url']) ? 'text-primary' : '' }}">
                        {{ $item['name'] }}
                    </a>

                    {{-- Insert "Used Laptop" after 2 links --}}
                    @if ($index === 0)
                        @if (count($brands) > 0)
                            <div class="relative group">
                                <button
                                    class="flex items-center space-x-1 hover:text-primary font-medium transition-colors duration-200">
                                    <span>Used Laptop</span>
                                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:rotate-180"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                {{-- Dropdown Menu --}}
                                <div
                                    class="absolute left-0 mt-5 w-64 bg-light rounded-xs border-0.25 py-0.5 z-5
                        opacity-0 scale-75 invisible group-hover:opacity-100 group-hover:scale-100 group-hover:visible
                        transition-all duration-300 ease-out">

                                    @foreach ($brands as $brand)
                                        <div class="relative group/brand">
                                            <a href="{{ $brand['url'] }}"
                                                class="flex items-center justify-between px-3.5 py-1.5 hover:bg-gray-50 transition-colors duration-150">
                                                <div class="flex items-center gap-2.5">
                                                    @if ($brand['logo'])
                                                        <img src="{{ Storage::url($brand['logo']) }}"
                                                            alt="{{ $brand['name'] }}"
                                                            class="w-auto h-4 object-contain">
                                                    @endif
                                                    <span class="font-medium line-clamp-1">{{ $brand['name'] }}</span>
                                                </div>

                                                @if (is_array($brand['series']) && count($brand['series']) > 0)
                                                    <svg class="size-3.5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                @endif
                                            </a>

                                            {{-- Series Submenu --}}
                                            @if (is_array($brand['series']) && count($brand['series']) > 0)
                                                <div
                                                    class="absolute left-full top-0 ml-px w-56 bg-light rounded-xs border-0.25 py-1.5 z-5
                                        opacity-0 scale-75 invisible group-hover/brand:opacity-100 group-hover/brand:scale-100 group-hover/brand:visible
                                        transition-all duration-100 ease-out">

                                                    @foreach ($brand['series'] as $series)
                                                        @php
                                                            $seriesSlug = strtolower(str_replace(' ', '', $series));
                                                        @endphp
                                                        <a href="{{ route('products.index', ['series' => $seriesSlug]) }}"
                                                            class="block px-3.5 py-1 hover:bg-gray-50 transition-colors duration-150">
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
                    @endif
                @endforeach
            </div>


            <!-- Support Section -->
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <svg class="size-8 text-primary" fill="currentColor" viewBox="0 0 448 448">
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
                    <span class="font-semibold">24/7 Support</span>
                    <span class="text-sm opacity-75">{{ $site_setting->phone ?? '' }}</span>
                </a>
            </div>
        </div>
    </div>
</nav>
