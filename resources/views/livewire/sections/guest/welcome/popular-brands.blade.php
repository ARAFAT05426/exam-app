<?php
use Livewire\Volt\Component;
use App\Models\ProductBrand;

new class extends Component {
    public $brands;
    public $count = 5;

    public function mount()
    {
        $this->brands = ProductBrand::where('status', 'active')->orderBy('sort_order')->limit(20)->get();
    }
};
?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16 bg-gray-50">
    <div class="container">
        @if ($brands->isEmpty())
            <div class="text-center py-12">
                <p class="des">No brands available</p>
            </div>
        @else
            <div x-data="slider({ initialCount: {{ min($brands->count(), $count) }} })" class="relative group">
                <div class="overflow-hidden">
                    <div x-ref="track" class="flex transition-transform duration-300 ease-out select-none cursor-grab"
                        :class="{ 'cursor-grabbing': isDragging }" :style="`transform: translateX(${offset}px)`"
                        @mousedown="startDrag" @touchstart="startDrag" @mousemove="drag" @touchmove="drag"
                        @mouseup="endDrag" @touchend="endDrag" @mouseleave="endDrag">
                        @foreach ($brands as $brand)
                            <div class="flex-shrink-0 px-2.5" :style="`width: ${width}px`">
                                <a href="{{ route('products.index', ['brand' => $brand->id]) }}"
                                    class="h-full flex-center p-1.5 aspect-4/3 pointer-events-none"
                                    :class="{ 'pointer-events-auto': !isDragging }">
                                    @if ($brand['logo'])
                                        <img src="{{ Storage::url($brand['logo']) }}" alt="{{ $brand['name'] }}"
                                            class="object-contain opacity-75 hover:opacity-100 transition-opacity">
                                    @else
                                        <span class="des font-medium">{{ $brand['name'] }}</span>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('slider', ({
                initialCount
            }) => ({
                offset: 0,
                width: 0,
                current: 0,
                timer: null,
                isDragging: false,
                startPos: 0,
                currentTranslate: 0,
                prevTranslate: 0,
                dragThreshold: 50,
                count: initialCount,

                init() {
                    this.updateCountAndWidth();
                    this.startAutoplay();
                    window.addEventListener('resize', () => {
                        this.updateCountAndWidth();
                        this.goto(this.current);
                    });
                },

                updateCountAndWidth() {
                    const w = window.innerWidth;
                    if (w < 640) { // Mobile: max 2 items visible
                        this.count = Math.min(this.count, 2);
                    } else if (w < 1024) { // Tablet: max 3 items visible
                        this.count = Math.min(this.count, 3);
                    } else { // Desktop: original count
                        this.count = initialCount;
                    }
                    this.width = this.$el.offsetWidth / this.count;
                },

                startAutoplay() {
                    this.timer = setInterval(() => {
                        if (!this.isDragging) this.next();
                    }, 2500);
                },

                resetAutoplay() {
                    clearInterval(this.timer);
                    setTimeout(() => this.startAutoplay(), 1000);
                },

                next() {
                    this.current = (this.current + 1) % this.maxIndex();
                    this.goto(this.current);
                },

                prev() {
                    this.current = (this.current - 1 + this.maxIndex()) % this.maxIndex();
                    this.goto(this.current);
                },

                maxIndex() {
                    return Math.max(1, this.$refs.track.children.length - this.count + 1);
                },

                goto(index) {
                    this.current = Math.max(0, Math.min(index, this.maxIndex() - 1));
                    this.offset = -this.current * this.width;
                    this.currentTranslate = this.prevTranslate = this.offset;
                },

                startDrag(e) {
                    // Prevent drag if the event target is inside a link (<a>)
                    if (e.target.closest('a')) {
                        return; // do not start dragging on click inside links
                    }

                    clearInterval(this.timer);
                    this.isDragging = true;
                    this.startPos = this.getX(e);
                },

                drag(e) {
                    if (!this.isDragging) return;
                    const diff = this.getX(e) - this.startPos;
                    const min = -(this.maxIndex() - 1) * this.width;
                    this.currentTranslate = Math.max(min, Math.min(0, this.prevTranslate + diff));
                    this.offset = this.currentTranslate;
                },

                endDrag() {
                    if (!this.isDragging) return;
                    this.isDragging = false;

                    const moved = this.currentTranslate - this.prevTranslate;
                    if (Math.abs(moved) > this.dragThreshold) {
                        moved < 0 ? this.next() : this.prev();
                    } else {
                        this.goto(this.current);
                    }
                    this.resetAutoplay();
                },

                getX(e) {
                    return e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
                }
            }));
        });
    </script>
@endpush
