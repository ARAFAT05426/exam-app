<?php

use App\Models\Blog;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;

new class extends Component {
    public Collection $blogs;

    public function mount(): void
    {
        // Fetch the latest 3 blogs, ordered by their publication date
        $this->blogs = Blog::active()->latest()->take(3)->get();
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16 bg-slate-50/25">
    <div class="container space-y-3.5 md:space-y-5 lg:space-y-8">

        <x-sections.section-header class="mb-8" title="Latest News"
            actionItem="<a href='{{ route('blogs.index') }}' class='inline-flex items-center gap-1.5 text-sm md:text-base font-medium hover:underline transition-all'>
                            Explore more
                            <svg class='size-3.5' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'>
                                <path d='M5 12h14'/>
                                <path d='m12 5 7 7-7 7'/>
                            </svg>
                        </a>" />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5 md:gap-3.5">
            @forelse ($blogs as $blog)
                <livewire:cards.blog :blog="$blog" wire:key="blog-{{ $blog->id }}" />
            @empty
                <p class="col-span-full des text-center italic">No blog posts found.</p>
            @endforelse
        </div>
    </div>
</section>
