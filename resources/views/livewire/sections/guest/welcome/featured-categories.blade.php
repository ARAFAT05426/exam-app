<?php
// isset($category['image']) ? Storage::url($category['image']) : asset('images/default-category-icon.svg')

use Livewire\Volt\Component;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    public $categories = [];
    public $count = 0;

    public function mount()
    {
        $this->categories = ProductCategory::query()->activeProducts()->limit(10)->get();

        $this->count = count($this->categories);
    }
};
?>

<section x-data="categorySlider" class="py-8 md:py-12 xl:py-16">
    <div class="container space-y-8">
        <!-- Header + Controls -->
        <div class="flex items-center justify-between">
            <x-sections.section-header title="Featured Categories" />

            @if ($count > 0)
                <div class="flex gap-2">
                    <button @click="prev"
                        class="px-2.5 py-1.5 border-0.25 rounded-xs hover:bg-primary hover:text-white transition-all"
                        aria-label="Previous slide" :disabled="index <= 0"
                        :class="{ 'opacity-50 cursor-not-allowed': index <= 0 }">
                        <x-icons.prev class="size-3.5" />
                    </button>
                    <button @click="next"
                        class="px-2.5 py-1.5 border-0.25 rounded-xs hover:bg-primary hover:text-white transition-all"
                        aria-label="Next slide" :disabled="index >= maxIndex"
                        :class="{ 'opacity-50 cursor-not-allowed': index >= maxIndex }">
                        <x-icons.next class="size-3.5" />
                    </button>
                </div>
            @endif
        </div>

        <!-- Category Items -->
        @if ($count === 0)
            <div class="min-h-80 flex-center">
                <p class="text-center opacity-75">No categories found.</p>
            </div>
        @else
            <!-- Fixed responsive widths to ensure complete cards -->
            <div x-ref="slider"
                class="flex gap-3.5 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-1">
                @foreach ($categories as $category)
                    <div class="flex-shrink-0 w-full md:w-72 lg:w-80 xl:w-72 2xl:w-80 snap-start">
                        <a href="{{ route('products.index', ['category' => $category->id]) }}"
                            class="block bg-primary/5 border-0.25 rounded-xs overflow-hidden text-center h-full hover:shadow-sm transition">
                            <div class="rounded-b-[50%] p-5 border-b-8 border-primarybg-bg-primary">
                                <img src="{{ Storage::url($category['image']) ?? '' }}" alt="{{ $category['name'] }}"
                                    class="w-full max-h-28 mx-auto object-contain"
                                    onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'"
                                    loading="lazy" draggable="false" />
                            </div>
                            <div class="p-5">
                                <h3 class="h6 line-clamp-1 hover:text-primary transition">
                                    {{ $category['name'] }}
                                </h3>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('categorySlider', () => ({
            slider: null,
            itemWidth: 0,
            index: 0,
            maxIndex: 0,
            totalItems: {{ $count }},
            visibleItems: 1,

            init() {
                this.slider = this.$refs.slider;
                this.calculate();

                // Recalculate on window resize with debounce
                let resizeTimeout;
                window.addEventListener('resize', () => {
                    clearTimeout(resizeTimeout);
                    resizeTimeout = setTimeout(() => {
                        this.calculate();
                    }, 150);
                });

                // Track scroll position for current index
                this.slider?.addEventListener('scroll', () => {
                    this.updateIndex();
                });
            },

            calculate() {
                if (!this.slider) return;

                const firstItem = this.slider.querySelector('div');
                if (firstItem) {
                    // Use getBoundingClientRect for more accurate measurements
                    const itemRect = firstItem.getBoundingClientRect();
                    const gap = parseFloat(getComputedStyle(this.slider).gap) || 14;
                    this.itemWidth = itemRect.width + gap;

                    // Get container width
                    const containerRect = this.slider.getBoundingClientRect();

                    // Calculate how many complete items fit
                    this.visibleItems = Math.floor(containerRect.width / this.itemWidth);
                    this.visibleItems = Math.max(1, this.visibleItems); // At least 1

                    // Maximum scroll index
                    this.maxIndex = Math.max(0, this.totalItems - this.visibleItems);
                }
            },

            updateIndex() {
                if (!this.slider || this.itemWidth === 0) return;

                const scrollLeft = this.slider.scrollLeft;
                this.index = Math.round(scrollLeft / this.itemWidth);
            },

            next() {
                if (this.index >= this.maxIndex) return;

                this.index++;
                this.scrollToIndex(this.index);
            },

            prev() {
                if (this.index <= 0) return;

                this.index--;
                this.scrollToIndex(this.index);
            },

            scrollToIndex(index) {
                if (!this.slider) return;

                const targetScrollLeft = index * this.itemWidth;
                this.slider.scrollTo({
                    left: targetScrollLeft,
                    behavior: 'smooth'
                });
            }
        }));
    });
</script>
