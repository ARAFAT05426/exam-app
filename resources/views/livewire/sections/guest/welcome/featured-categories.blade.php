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
        $this->categories = ProductCategory::query()->active()->limit(8)->get();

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
                    <button @click="scrollPrev"
                        class="px-2.5 py-1.5 border-0.25 rounded-xs hover:bg-primary hover:text-white transition-all"
                        aria-label="Previous slide">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none">
                            <path d="M4 12L10 6M4 12L10 18M4 12H14.5M20 12H17.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <button @click="scrollNext"
                        class="px-2.5 py-1.5 border-0.25 rounded-xs hover:bg-primary hover:text-white transition-all"
                        aria-label="Next slide">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none">
                            <path d="M4 12H6.5M20 12L14 6M20 12L14 18M20 12H9.5" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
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
            <div x-ref="slider"
                class="flex gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth px-1">
                @foreach ($categories as $category)
                    <div class="flex-shrink-0 w-full md:w-[18.4rem] snap-start">
                        <a href="#"
                            class="block bg-primary/10 border-0.25 rounded overflow-hidden text-center h-full hover:shadow-sm transition">
                            <div class="rounded-b-[50%] p-5 border-b-4 border-primary bg-light">
                                <img src="{{ $category['image'] }}" alt="{{ $category['name'] }}"
                                    class="w-full max-h-28 mx-auto object-contain" loading="lazy" draggable="false" />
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

            init() {
                this.slider = this.$refs.slider;
                // Calculate scroll distance (item width + gap)
                const item = this.slider.querySelector('div');
                if (item) {
                    const gap = parseFloat(getComputedStyle(this.slider).gap) || 16;
                    this.itemWidth = item.offsetWidth + gap;
                }
            },

            scrollNext() {
                this.slider?.scrollBy({
                    left: this.itemWidth,
                    behavior: 'smooth'
                });
            },

            scrollPrev() {
                this.slider?.scrollBy({
                    left: -this.itemWidth,
                    behavior: 'smooth'
                });
            }
        }));
    });
</script>
