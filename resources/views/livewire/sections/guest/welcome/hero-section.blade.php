<?php

use Livewire\Volt\Component;
use App\Models\Banner;
use Carbon\Carbon;

new class extends Component {
    public array $slides = [];
    public array $slides_1 = [];
    public array $slides_2 = [];

    public function mount(): void
    {
        $now = Carbon::now();

        $this->slides = Banner::query()
            ->where('status', 'active')
            ->where('type', 'main_banner')
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->orderBy('sort_order')
            ->get()
            ->toArray();

        $this->slides_1 = Banner::query()
            ->where('status', 'active')
            ->whereIn('type', ['side_banner_1', 'announcement'])
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->orderBy('sort_order')
            ->get()
            ->toArray();

        $this->slides_2 = Banner::query()
            ->where('status', 'active')
            ->where('type', 'side_banner_2')
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->orderBy('sort_order')
            ->get()
            ->toArray();
    }
}; ?>

@push('head')
    @if (!empty($slides) && isset($slides[0]['bg_image']))
        <link rel="preload" href="{{ Storage::url($slides[0]['bg_image']) }}" as="image" fetchpriority="high">
    @endif
@endpush

<section class="relative py-3.5 sm:py-5 md:py-6 xl:py-8" aria-label="Hero carousel">
    <div x-data="{
        hero: heroCarousel({{ count($slides) }}),
    }" class="container group">
        <div class="relative grid grid-cols-1 md:grid-cols-3 gap-3.5 overflow-hidden">

            {{-- Main Hero Slider (2/3 width) --}}
            <div class="md:col-span-2 relative overflow-hidden rounded-xs">
                <div class="aspect-4/3 md:aspect-[none] flex transition-transform duration-500 ease-in-out"
                    x-bind:style="`transform: translateX(-${hero.currentIndex * 100}%);`" aria-live="polite">

                    @forelse($slides as $slide)
                        <div class="relative w-full flex-shrink-0 border-0.25" role="group"
                            aria-roledescription="slide" aria-label="Slide {{ $loop->iteration }}">
                            @if ($slide['link'] && !$slide['button_text'])
                                <a href="{{ $slide['link'] }}" class="block w-full h-full" aria-label="Slide link">
                            @endif

                            <img src="{{ Storage::url($slide['bg_image']) }}" alt=""
                                class="w-full h-full object-cover object-center"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                @if ($loop->first) fetchpriority="high" decoding="sync" @endif>

                            <div class="absolute inset-0 flex flex-col justify-center px-8 md:px-10 py-5 md:py-8">
                                @if ($slide['heading'])
                                    <h2 class="h3 font-montserrat mb-2.5">{{ $slide['heading'] }}
                                    </h2>
                                @endif
                                @if ($slide['sub_heading'])
                                    <h3 class="h6 mb-3.5">{{ $slide['sub_heading'] }}
                                    </h3>
                                @endif
                                @if ($slide['description'])
                                    <p class="max-w-xl des mb-2.5">{{ $slide['description'] }}</p>
                                @endif
                                @if ($slide['button_text'])
                                    <div>
                                        <a href="{{ $slide['link'] ?? '#' }}"
                                            class="inline-block px-6 py-1.5 md:py-2.5 font-medium text-xs md:text-base text-white bg-primary hover:bg-primary-dark rounded-xs transition-colors">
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
                        <div class="w-full h-full flex-shrink-0 flex-center border-0.25">
                            <p class="des italic">No hero banners available</p>
                        </div>
                    @endforelse
                </div>

                @if (count($slides) > 1)
                    <div class="absolute inset-0 w-full flex-between pointer-events-none">
                        <button x-on:click="hero.previous()"
                            class="pointer-events-auto ml-2.5 p-2 md:p-2.5 py-1.5 md:py-2 rounded-xs bg-primary text-white bg-opacity-85 hover:bg-opacity-100 transition-all opacity-0 group-hover:opacity-100"
                            aria-label="Previous slide">
                            <x-icons.prev class="size-2.5 md:size-3.5" />
                        </button>

                        <button x-on:click="hero.next()"
                            class="pointer-events-auto mr-2.5 p-2 md:p-2.5 py-1.5 md:py-2 rounded-xs bg-primary text-white bg-opacity-85 hover:bg-opacity-100 transition-all opacity-0 group-hover:opacity-100"
                            aria-label="Next slide">
                            <x-icons.next class="size-2.5 md:size-3.5" />
                        </button>
                    </div>

                    <div class="absolute bottom-2.5 left-1/2 transform -translate-x-1/2 flex gap-1.5" role="tablist">
                        @foreach (range(0, count($slides) - 1) as $i)
                            <button x-on:click="hero.goTo({{ $i }})"
                                class="h-2 rounded-full transition-all duration-300"
                                :class="hero.currentIndex === {{ $i }} ? 'w-6 bg-primary' :
                                    'w-3 bg-white/50 hover:bg-white/70'"
                                role="tab" :aria-selected="hero.currentIndex === {{ $i }}"
                                :tabindex="hero.currentIndex === {{ $i }} ? '0' : '-1'">
                                <span class="sr-only">Go to slide {{ $i + 1 }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Two Small Sliders (1/3 width) --}}
            <div class="md:col-span-1 grid grid-rows-1 md:grid-rows-2 gap-3.5">
                <livewire:sections.guest.welcome.side-banner :banners="$slides_1"
                    label-no-banners="No feature or announcement banners" />
                <livewire:sections.guest.welcome.side-banner :banners="$slides_2"
                    label-no-banners="No promotion, event, or collection banners" />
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
                    if (index >= 0 && index < count) this.currentIndex = index;
                },
                autoplay() {
                    if (!this.reducedMotion && document.visibilityState === 'visible') {
                        this.interval = setInterval(() => this.next(), this.intervalDuration);
                    }
                },
                pause() {
                    clearInterval(this.interval);
                    this.interval = null;
                },
                resume() {
                    if (!this.interval && !this.reducedMotion) this.autoplay();
                }
            }));
        });
    </script>
@endpush
