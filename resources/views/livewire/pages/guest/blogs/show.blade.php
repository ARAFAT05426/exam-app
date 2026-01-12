{{-- resources/views/livewire/pages/guest/blogs/show.blade.php --}}

<?php

use App\Models\Blog;
use Livewire\Volt\Component;

new class extends Component {
    /**
     * The blog model instance, injected via route model binding.
     */
    public Blog $blog;

    public function mount(): void
    {
        // Increment the view count each time the page is loaded
        $this->blog->incrementViews();
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16 min-h-screen">
    <div class="container space-y-3.5 md:space-y-5 lg:space-y-8 relative">

        {{-- Uitgelichte blogafbeelding --}}
        @if ($blog->featured_image)
        <img src="{{ Storage::url($blog->featured_image) }}" alt="{{ $blog->title }}" class="h-[75vh] w-auto">
        @endif

        {{-- Blogtitel --}}
        <h1 class="h2 font-bold">{{ $blog->title }}</h1>

        {{-- Blog metadata --}}
        <div class="flex flex-wrap items-center gap-3 text-sm des border-b pb-3">
            {{-- <span>Door Admin</span>
            <span>&bull;</span> --}}
            <span>{{ $blog->created_at->locale('nl')->translatedFormat('j F Y') }}</span>
            <span>&bull;</span>
            <span>{{ $blog->read_time }} min leestijd</span>
        </div>

        {{-- Bloginhoud --}}
        <div class="prose prose-lg max-w-none">
            {!! $blog->content !!}
        </div>
    </div>
</section>