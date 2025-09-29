<?php

use Livewire\Volt\Component;
use App\Models\Banner;
use Carbon\Carbon;

new class extends Component {
    public $banners;

    private const MAX_BANNERS = 3;
    private const GRID_LAYOUTS = [
        1 => [['class' => 'md:col-span-6', 'aspect' => 'aspect-[16/8]']],
        2 => [['class' => 'md:col-span-3', 'aspect' => 'aspect-[4/3]'], ['class' => 'md:col-span-3', 'aspect' => 'aspect-[4/3]']],
        3 => [['class' => 'md:col-span-3', 'aspect' => 'aspect-[4/3]'], ['class' => 'md:col-span-3', 'aspect' => 'aspect-[4/3]'], ['class' => 'md:col-span-6', 'aspect' => 'aspect-[6/3]']],
    ];

    public function mount(): void
    {
        $this->banners = $this->getActiveBanners();
    }

    private function getActiveBanners()
    {
        $now = Carbon::now();

        return Banner::query()
            ->where('status', 'active')
            ->whereIn('type', ['promotion', 'event'])
            ->where(function ($query) use ($now) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', $now);
            })
            ->orderBy('sort_order')
            ->take(self::MAX_BANNERS)
            ->get();
    }

    public function getBannerLayout(int $index): array
    {
        $count = $this->banners->count();
        $layouts = self::GRID_LAYOUTS[$count] ?? self::GRID_LAYOUTS[3];

        return $layouts[$index] ?? ['class' => 'md:col-span-3', 'aspect' => 'aspect-[4/5]'];
    }

    public function shouldShowDescription(int $index): bool
    {
        return $index < 3; // Show description for all 3 banners
    }

    public function getContentAlignment(int $index): string
    {
        $count = $this->banners->count();

        // For 3 banners layout, align the bottom banner (index 2) differently
        if ($count === 3 && $index === 2) {
            return 'justify-center items-center text-center';
        }

        return $index === 0 ? 'justify-center' : 'justify-end';
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container grid grid-cols-1 md:grid-cols-6 gap-5">
        @forelse ($banners as $index => $banner)
            @php
                $layout = $this->getBannerLayout($index);
            @endphp
            <article class="{{ $layout['class'] }} {{ $layout['aspect'] }} relative overflow-hidden rounded-xs group"
                role="group" aria-roledescription="slide" aria-label="Slide {{ $index + 1 }}">

                {{-- Wrap the entire banner in link if button_text is empty --}}
                @if ($banner->link && !$banner->button_text)
                    <a href="{{ $banner->link }}" class="absolute inset-0 block w-full h-full" aria-label="Slide link">
                @endif

                {{-- Banner image --}}
                <img src="{{ Storage::url($banner->bg_image) }}" alt="{{ $banner->heading }}"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                    loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                    @if ($index === 0) fetchpriority="high" decoding="sync" @endif>

                {{-- Banner content --}}
                <div
                    class="absolute inset-0 bg-gradient-to-r from-black/40 to-black/20 flex flex-col p-5 sm:p-8 xl:p-12 {{ $this->getContentAlignment($index) }}">
                    @if ($banner->sub_heading)
                        <h5 class="text-sm sm:text-base font-semibold text-white/90 mb-2">
                            {{ $banner->sub_heading }}
                        </h5>
                    @endif

                    <h3 class="text-xl sm:text-2xl xl:text-3xl font-montserrat font-bold leading-tight text-white mb-3">
                        {{ $banner->heading }}
                    </h3>

                    @if ($banner->description && $this->shouldShowDescription($index))
                        <p class="text-sm sm:text-base text-white/90 mb-4 line-clamp-3">
                            {{ $banner->description }}
                        </p>
                    @endif

                    @if ($banner->button_text && $banner->link)
                        <a href="{{ $banner->link }}"
                            class="w-fit btn btn-primary px-6 py-3 inline-flex items-center gap-2 transition-all duration-200 hover:scale-105"
                            @if (str_starts_with($banner->link, 'http')) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $banner->button_text }}
                            <i class="fas fa-arrow-right transition-transform duration-200 group-hover:translate-x-1"
                                aria-hidden="true"></i>
                        </a>
                    @endif
                </div>

                @if ($banner->link && !$banner->button_text)
                    </a>
                @endif
            </article>
        @empty
            <div class="col-span-6 py-16 text-center">
                <div class="aspect-3/2 mx-auto">
                    <p class="des italic">
                        No promotional banners are currently available.
                    </p>
                </div>
            </div>
        @endforelse
    </div>
</section>
