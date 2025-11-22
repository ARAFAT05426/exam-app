<?php

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public Collection $categories;

    public function mount(): void
    {
        // Fetch active categories, ordered by the 'order' column
        $this->categories = Category::active()->orderBy('order')->get();
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16 bg-slate-50/25">
    <div class="container space-y-3.5 md:space-y-5 lg:space-y-8">
        <h2 class="h3 font-bold text-center">Top <span
                class="relative after:content-[''] after:absolute after:inset-x-0 after:bottom-1.5 after:w-full after:h-3.5 after:bg-primary after:-z-1">Levels</span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5 md:gap-3.5">
            @forelse ($categories as $category)
                <div class="bg-bg-primary border-0.25 transition-all duration-300 overflow-hidden
            hover:shadow-[5px_5px_0_0_rgb(var(--primary)/0.5)]
            hover:-translate-y-1.5"
                    wire:key="category-{{ $category->id }}">
                    <div class="p-5 md:p-8 space-y-2.5 md:space-y-3.5">
                        <h3 class="h5 font-bold capitalize">{{ $category->name }}</h3>
                        @if ($category->description)
                            <p class="md:text-lg opacity-85">{{ Str::limit($category->description, 100) }}</p>
                        @endif
                        <a href="{{ route('slug.show', $category->slug) }}"
                            class="inline-flex items-center text-primary hover:text-primary-hover font-medium">
                            View Category
                            <svg class="ml-1.5 mt-1 size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>

            @empty
                <p class="col-span-full des text-center italic">No categories found.</p>
            @endforelse
        </div>
    </div>
</section>
