<?php
// Mobile Menu Component (new)
use Livewire\Volt\Component;
use App\Models\ProductBrand;

new class extends Component {
    public array $items = [];
    public array $brands = [];
    public array $openBrands = [];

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

    public function toggleBrand($brandId)
    {
        if (in_array($brandId, $this->openBrands)) {
            $this->openBrands = array_diff($this->openBrands, [$brandId]);
        } else {
            $this->openBrands[] = $brandId;
        }
    }

    private function isCurrentRoute(string $url): bool
    {
        return request()->url() === $url;
    }
};
?>

<div class="container py-3.5 space-y-1.5">
    <!-- Main Navigation Items -->
    @foreach ($items as $item)
        <a href="{{ $item['url'] }}"
            class="block py-1 hover:text-primary font-medium transition-colors duration-200 {{ $this->isCurrentRoute($item['url']) ? 'text-primary' : '' }}">
            {{ $item['name'] }}
        </a>
    @endforeach

    <!-- Used Laptop Section -->
    @if (count($brands) > 0)
        <div class="border-t pt-1.5">
            <h3 class="font-semibold mb-1.5">Used Laptop</h3>

            <div class="max-h-60 overflow-y-auto">
                @foreach ($brands as $brand)
                    <div class="mb-1.5">
                        <div class="flex items-center justify-between">
                            <a href="{{ $brand['url'] }}" class="flex items-center gap-2.5 py-1 flex-1 min-w-0">
                                @if ($brand['logo'])
                                    <img src="{{ Storage::url($brand['logo']) }}" alt="{{ $brand['name'] }}"
                                        class="w-auto h-3 object-contain flex-shrink-0">
                                @endif
                                <span class="text-sm font-medium truncate">{{ $brand['name'] }}</span>
                            </a>

                            @if (is_array($brand['series']) && count($brand['series']) > 0)
                                <button wire:click="toggleBrand({{ $brand['id'] }})"
                                    class="px-2.5 py-1 hover:bg-gray-100 rounded-full transition-colors">
                                    <svg class="size-3.5 transition-transform duration-200 {{ in_array($brand['id'], $openBrands) ? 'rotate-180' : '' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>

                        @if (is_array($brand['series']) && count($brand['series']) > 0 && in_array($brand['id'], $openBrands))
                            <div class="ml-3.5 mt-2 space-y-0.5 border-l-0.25 pl-2.5">
                                @foreach ($brand['series'] as $series)
                                    @php
                                        $seriesSlug = strtolower(str_replace(' ', '', $series));
                                    @endphp
                                    <a href="{{ route('products.index', ['series' => $seriesSlug]) }}"
                                        class="block py-0.5 text-xs opacity-75 hover:text-primary transition-colors">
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

    <!-- Support Section -->
    <div class="border-t-0.25 pt-5">
        <a href="tel:{{ $site_setting->phone ?? '' }}"
            class="flex items-center gap-3 hover:text-primary transition-colors duration-200">
            <svg class="w-6 h-6 text-primary flex-shrink-0" fill="currentColor" viewBox="0 0 448 448">
                <path
                    d="M384,172.4C384,83.6,312.4,12,224,12S64,83.6,64,172c0,0,0,0,0,0.4C28.4,174.4,0,204,0,240v8c0,37.6,30.4,68,68,68h3.6 l28.4,45.2c20,32,54,50.8,91.6,50.8h5.6c3.6,13.6,16,24,30.8,24c17.6,0,32-14.4,32-32c0-17.6-14.4-32-32-32 c-14.8,0-27.2,10.4-30.8,24h-5.6c-32,0-61.2-16.4-78-43.6L90.4,316H96c8.8,0,16-7.2,16-16V188c0-8.8-7.2-16-16-16H80 c0-79.6,64.4-144,144-144s144,64.4,144,144h-16c-8.8,0-16,7.2-16,16v112c0,8.8,7.2,16,16,16h28c37.6,0,68-30.4,68-68v-8 C448,204,419.6,174.4,384,172.4z M228,388c8.8,0,16,7.2,16,16s-7.2,16-16,16s-16-7.2-16-16S219.2,388,228,388z M96,188v112H68 c-28.8,0-52-23.2-52-52v-8c0-28.8,23.2-52,52-52H96z M432,248c0,28.8-23.2,52-52,52h-28V188h28c28.8,0,52,23.2,52,52V248z">
                </path>
            </svg>
            <div>
                <div class="font-semibold">24/7 Support</div>
                <div class="text-sm opacity-75">{{ $site_setting->phone ?? '' }}</div>
            </div>
        </a>
    </div>
</div>
