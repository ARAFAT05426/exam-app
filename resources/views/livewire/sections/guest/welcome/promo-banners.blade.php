<?php

use Livewire\Volt\Component;
use App\Models\Banner;
use Carbon\Carbon;

new class extends Component {
    public $banners;

    private const MAX_BANNERS = 3;
    private const GRID_LAYOUTS = [
        1 => ['md:col-span-6'],
        2 => ['md:col-span-3', 'md:col-span-3'],
        3 => ['md:col-span-2 md:row-span-2', 'md:col-span-4', 'md:col-span-4'],
        4 => ['md:col-span-2 md:row-span-2', 'md:col-span-4', 'md:col-span-4', 'md:col-span-6'],
        5 => ['md:col-span-2 md:row-span-2', 'md:col-span-4', 'md:col-span-4', 'md:col-span-3', 'md:col-span-3'],
        6 => ['md:col-span-2 md:row-span-2', 'md:col-span-4', 'md:col-span-4', 'md:col-span-3', 'md:col-span-3', 'md:col-span-6'],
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

    public function bannerClass(int $index): string
    {
        $count = $this->banners->count();
        $layouts = self::GRID_LAYOUTS[$count] ?? self::GRID_LAYOUTS[6];

        return $layouts[$index] ?? 'md:col-span-3';
    }

    public function shouldShowDescription(int $index): bool
    {
        return in_array($index, [0, 1, 2], true);
    }

    public function getContentAlignment(int $index): string
    {
        return $index === 0 ? 'justify-center' : 'justify-end';
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container grid grid-cols-1 md:grid-cols-6 gap-5">
        @forelse ($banners as $index => $banner)
            <article class="{{ $this->bannerClass($index) }} relative min-h-52 overflow-hidden rounded-xs group">
                <img src="{{ Storage::url($banner->bg_image) }}" alt="{{ $banner->heading }}"
                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                    loading="{{ $index === 0 ? 'eager' : 'lazy' }}" />

                <div
                    class="absolute inset-0 bg-black/20 flex flex-col p-5 sm:p-10 xl:p-14 {{ $this->getContentAlignment($index) }}">
                    @if ($banner->sub_heading)
                        <h5 class="text-sm sm:text-base font-semibold text-white/90">
                            {{ $banner->sub_heading }}
                        </h5>
                    @endif

                    <h3 class="text-xl sm:text-2xl xl:text-3xl font-playfair font-bold leading-tight text-white">
                        {{ $banner->heading }}
                    </h3>

                    @if ($banner->description && $this->shouldShowDescription($index))
                        <p class="text-sm sm:text-base mt-2 text-white/90">
                            {{ $banner->description }}
                        </p>
                    @endif

                    @if ($banner->button_text && $banner->link)
                        <a href="{{ $banner->link }}"
                            class="w-fit btn btn-primary px-5 py-2.5 mt-4 inline-flex items-center gap-2"
                            @if (str_starts_with($banner->link, 'http')) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $banner->button_text }}
                            <i class="fas fa-long-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-6 py-12">
                <p class="des text-center italic">
                    No active promotional banners available at this time.
                </p>
            </div>
        @endforelse
    </div>
</section>
