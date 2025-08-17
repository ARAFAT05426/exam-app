<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $banners = [];

    public function mount(array $banners)
    {
        $this->banners = $banners;
    }
}; ?>

<div x-data="{
    currentIndex: 0,
    count: {{ count($banners) }},
    goTo(index) {
        if (index >= 0 && index < this.count) this.currentIndex = index;
    }
}" class="relative rounded-xs overflow-hidden border-0.25">
    <div class="flex transition-transform duration-500 ease-in-out"
        x-bind:style="`transform: translateX(-${currentIndex * 100}%);`" aria-live="polite">
        @forelse($banners as $banner)
            <div class="relative aspect-4/3 w-full flex-shrink-0" role="group" aria-roledescription="slide"
                aria-label="Slide {{ $loop->iteration }}">
                <a href="{{ $banner['link'] ?? '#' }}">
                    <img src="{{ Storage::url($banner['bg_image']) }}" alt="{{ $banner['heading'] ?? 'Banner image' }}"
                        class="w-full h-full object-cover object-center"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                    <div class="absolute inset-0 flex flex-col justify-center p-5 ">
                        @if ($banner['heading'])
                            <h3 class="h6 mb-2">{{ $banner['heading'] }}</h3>
                        @endif
                        @if ($banner['description'])
                            <p class="text-sm">{{ $banner['description'] }}</p>
                        @endif
                    </div>
                </a>
            </div>
        @empty
            <div class="w-full h-full aspect-4/3 flex-center">
                <p class="des italic">No banners available</p>
            </div>
        @endforelse
    </div>

    @if (count($banners) > 1)
        <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex gap-1" role="tablist">
            @foreach (range(0, count($banners) - 1) as $i)
                <button x-on:click="goTo({{ $i }})" class="h-1.5 rounded-full transition-all duration-300"
                    :class="currentIndex === {{ $i }} ? 'w-4 bg-primary' : 'w-2 bg-white/50 hover:bg-white/70'"
                    role="tab" :aria-selected="currentIndex === {{ $i }}"
                    :tabindex="currentIndex === {{ $i }} ? '0' : '-1'">
                    <span class="sr-only">Go to slide {{ $i + 1 }}</span>
                </button>
            @endforeach
        </div>
    @endif
</div>
