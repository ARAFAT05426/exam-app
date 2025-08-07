<?php

use Livewire\Volt\Component;
use App\Models\HeroSlide;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    public $slides = [];
    public $count = 0;

    public function mount()
    {
        $this->slides = HeroSlide::active()->ordered()->get()->toArray();
        $this->count = count($this->slides);
    }
}; ?>

@push('head')
    @isset($slides[0]['bg_image'])
        <link rel="preload" href="{{ Storage::url($slides[0]['bg_image']) }}" as="image" fetchpriority="high">
    @endisset
@endpush

<section class="relative py-3.5 sm:py-5 md:py-6 xl:py-8" aria-label="Hero carousel">
    <div x-data="heroCarousel({{ $count }})" class="container group">
        <div class="relative grid grid-cols-1 md:grid-cols-3 gap-3.5 overflow-hidden">
            <!-- Main Big Slider (2/3 width) -->
            <div class="md:col-span-2 relative overflow-hidden rounded-xs">
                <!-- Slides Container -->
                <div class="flex transition-transform duration-500 ease-in-out aspect-16/10"
                    x-bind:style="`transform: translateX(-${currentIndex * 100}%);`" aria-live="polite">

                    @forelse($slides as $slide)
                        <div class="relative w-full flex-shrink-0 border-0.25" role="group"
                            aria-roledescription="slide" aria-label="Slide {{ $loop->iteration }}">

                            @if ($slide['link'] && !$slide['button_text'])
                                <a href="{{ $slide['link'] }}" class="block w-full h-full" aria-label="Slide link">
                            @endif

                            <!-- Optimized Image Loading -->
                            <img src="{{ Storage::url($slide['bg_image']) }}" alt=""
                                class="w-full h-full object-cover object-center"
                                @if ($loop->first) loading="eager" fetchpriority="high" decoding="sync" @endif
                                @if (!$loop->first) loading="lazy" @endif>

                            <!-- Slide Content -->
                            <div class="absolute inset-0 flex flex-col justify-center p-8 text-white bg-black/20">
                                @if ($slide['heading'])
                                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-2">{{ $slide['heading'] }}
                                    </h2>
                                @endif

                                @if ($slide['sub_heading'])
                                    <h3 class="text-xl md:text-2xl font-semibold mb-3">{{ $slide['sub_heading'] }}</h3>
                                @endif

                                @if ($slide['description'])
                                    <p class="text-base md:text-lg max-w-2xl mb-4">{{ $slide['description'] }}</p>
                                @endif

                                @if ($slide['button_text'])
                                    <div>
                                        <a href="{{ $slide['link'] ?? '#' }}"
                                            class="inline-block px-6 py-3 bg-primary hover:bg-primary-dark text-white font-medium rounded-xs transition-colors">
                                            {{ $slide['button_text'] }}
                                        </a>
                                    </div>
                                @endif
                            </div>

                            @if ($slide['link'] && !$slide['button_text'])
                                </a>
                            @endif
                        </div>
                    @empty
                        <!-- Fallback Content -->
                        <div class="w-full h-full flex-shrink-0 flex-center border-0.25">
                            <p class="des italic">No slides available</p>
                        </div>
                    @endforelse
                </div>

                <!-- Navigation (only show if multiple slides) -->
                @if ($count > 1)
                    <div class="absolute inset-0 w-full flex-between pointer-events-none">
                        <button x-on:click="previous()"
                            class="pointer-events-auto ml-2.5 p-2.5 py-2 rounded-xs bg-primary text-white bg-opacity-85 hover:bg-opacity-100 transition-all opacity-0 group-hover:opacity-100"
                            aria-label="Previous slide">
                            <x-icons.prev class="size-4" />
                        </button>

                        <button x-on:click="next()"
                            class="pointer-events-auto mr-2.5 p-2.5 py-2 rounded-xs bg-primary text-white bg-opacity-85 hover:bg-opacity-100 transition-all opacity-0 group-hover:opacity-100"
                            aria-label="Next slide">
                            <x-icons.next class="size-4" />
                        </button>
                    </div>

                    <!-- Indicators -->
                    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-1.5" role="tablist">
                        @foreach (range(0, $count - 1) as $i)
                            <button x-on:click="goTo({{ $i }})"
                                class="h-2 rounded-full transition-all duration-300"
                                :class="currentIndex === {{ $i }} ? 'w-6 bg-primary' :
                                    'w-3 bg-white/50 hover:bg-white/70'"
                                role="tab" :aria-selected="currentIndex === {{ $i }}"
                                :tabindex="currentIndex === {{ $i }} ? '0' : '-1'">
                                <span class="sr-only">Go to slide {{ $i + 1 }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Two Small Divs (1/3 width) -->
            <div class="md:col-span-1 grid grid-rows-2 gap-3.5">
                <!-- First Small Slider/Content -->
                <div class="p-10 flex-center border-0.25">
                    <div class="text-center">
                        <h3 class="text-lg font-semibold mb-2">Featured Content</h3>
                        <p class="des">This can be another slider or static content</p>
                    </div>
                </div>

                <!-- Second Small Slider/Content -->
                <div class="p-10 flex-center border-0.25">
                    <div class="text-center">
                        <h3 class="text-lg font-semibold mb-2">Special Offer</h3>
                        <p class="des">Promotional content or another slider</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('heroCarousel', (count) => ({
                currentIndex: 0,
                interval: null,
                intervalDuration: 3500,
                reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

                init() {
                    if (count <= 1) return;

                    // Event listeners
                    document.addEventListener('visibilitychange', () =>
                        document.visibilityState === 'visible' ? this.resume() : this.pause()
                    );

                    this.resume();
                },

                next() {
                    this.currentIndex = (this.currentIndex + 1) % count;
                },

                previous() {
                    this.currentIndex = (this.currentIndex - 1 + count) % count;
                },

                goTo(index) {
                    if (index >= 0 && index < count) {
                        this.currentIndex = index;
                    }
                },

                autoplay() {
                    if (this.reducedMotion || document.visibilityState === 'hidden') return;
                    this.interval = setInterval(() => this.next(), this.intervalDuration);
                },

                pause() {
                    clearInterval(this.interval);
                },

                resume() {
                    if (!this.interval && !this.reducedMotion) {
                        this.autoplay();
                    }
                }
            }));
        });
    </script>
@endpush
