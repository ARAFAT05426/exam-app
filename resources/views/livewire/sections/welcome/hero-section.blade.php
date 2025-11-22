<?php

use Livewire\Volt\Component;
use App\Models\Banner;

new class extends Component {
    public array $slides = [];

    public function mount(): void
    {
        $now = now();

        $this->slides = Banner::active()->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $now))->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $now))->orderBy('sort_order')->get()->toArray();
    }
};
?>

@push('head')
    @if (!empty($slides[0]['bg_image']))
        <link rel="preload" href="{{ Storage::url($slides[0]['bg_image']) }}" as="image" fetchpriority="high">
    @endif
@endpush

<section class="relative group" aria-label="Hero carousel">
    <div x-data="carousel({{ count($slides) }})" class="relative w-full h-[85vh] sm:h-[70vh] md:h-[80vh] lg:h-[85vh] overflow-hidden">
        @forelse($slides as $slide)
            <div x-cloak x-show="current === {{ $loop->index }}" x-transition.opacity.duration.1000ms
                class="absolute inset-0 w-full h-full" role="group" aria-roledescription="slide"
                aria-label="Slide {{ $loop->iteration }}">

                @if ($slide['link'] && !$slide['button_text'])
                    <a href="{{ $slide['link'] }}" class="block w-full h-full" aria-label="Slide link">
                @endif

                <div class="relative w-full h-full">
                    <!-- Hero Image -->
                    <img src="{{ Storage::url($slide['bg_image']) }}" alt=""
                        class="absolute inset-0 w-full h-full object-cover animate-zoom-in-slow"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                        @if ($loop->first) fetchpriority="high" decoding="sync" @endif>

                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 md:inset-y-0 md:left-0 w-full md:w-3/4 bg-primary/95"
                        style="clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%);"></div>

                    <!-- Text Container -->
                    <div class="absolute inset-0 container py-8 flex items-center">
                        <div class="w-full md:w-3/5 flex flex-col justify-center gap-y-3.5 md:gap-y-5 text-white">

                            <div class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                                {!! $slide['content'] !!}
                            </div>

                            @if ($slide['button_text'])
                                <div class="mt-4 sm:mt-6">
                                    <a href="{{ $slide['link'] ?? '#' }}"
                                        class="relative inline-block bg-white text-primary px-5 md:px-8 py-2.5 md:py-3.5 h7 font-bold rounded-sm shadow hover:bg-primary-hover hover:text-white hover:shadow-xl transition-all duration-300 overflow-hidden">
                                        {{ $slide['button_text'] }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($slide['link'] && !$slide['button_text'])
                    </a>
                @endif
            </div>
        @empty
            <div class="w-full h-full flex-center">
                <p class="des italic">No hero banners available</p>
            </div>
        @endforelse
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('carousel', (count) => ({
                current: 0,
                interval: null,
                duration: 5000,
                motion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                visible: true,

                init() {
                    if (count <= 1) return;
                    document.addEventListener('visibilitychange', () => {
                        this.visible = document.visibilityState === 'visible';
                        this.visible ? this.startAutoplay() : this.stopAutoplay();
                    });
                    this.startAutoplay();
                },

                next() {
                    this.current = (this.current + 1) % count;
                },
                previous() {
                    this.current = (this.current - 1 + count) % count;
                },

                goTo(index) {
                    if (index >= 0 && index < count) {
                        this.current = index;
                        this.stopAutoplay();
                        this.startAutoplay();
                    }
                },

                startAutoplay() {
                    if (!this.motion && this.visible && !this.interval) {
                        this.interval = setInterval(() => this.next(), this.duration);
                    }
                },

                stopAutoplay() {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            }));
        });
    </script>
@endpush
