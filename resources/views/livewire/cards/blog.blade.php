<?php

use App\Models\Blog;
use Livewire\Volt\Component;

new class extends Component {
    public Blog $blog;
}; ?>

<article
    class="group bg-light border-0.25 border-opacity-35 hover:shadow-sm transition-all duration-300 overflow-hidden flex flex-col">
    {{-- Blog Uitgelichte Afbeelding --}}
    <a href="{{ route('blogs.show', $blog->slug) }}" class="block overflow-hidden">
        @if ($blog->featured_image)
        <img src="{{ Storage::url($blog->featured_image) }}" alt="{{ $blog->title }}"
            class="w-full h-44 md:h-52 object-cover group-hover:scale-105 transition-all duration-300" loading="lazy">
        @else
        <div class="w-full h-44 md:h-52 bg-muted flex-center">
            <span class="des italic">Geen Afbeelding</span>
        </div>
        @endif
    </a>

    <hr>

    <div class="p-5 flex flex-col flex-grow">
        {{-- Blog Meta --}}
        <div class="my-1.5 flex items-center gap-2.5 des">
            <span>{{ $blog->created_at->locale('nl')->translatedFormat('j F Y') }}</span>
            <span class="opacity-75">●</span>
            <span>{{ $blog->read_time }} min leestijd</span>
        </div>

        {{-- Blog Titel --}}
        <a href="{{ route('blogs.show', $blog->slug) }}" class="block">
            <h3 class="h6 font-playfair font-semibold line-clamp-1 group-hover:text-primary transition-all">
                {{ $blog->title }}
            </h3>
        </a>

        {{-- Blog Samenvatting --}}
        <p class="mt-2.5 des line-clamp-3 flex-grow">
            {{ $blog->excerpt ?? Str::limit(strip_tags($blog->content), 120) }}
        </p>

        {{-- Lees Meer Link --}}
        <a href="{{ route('blogs.show', $blog->slug) }}"
            class="mt-2.5 inline-block w-fit btn-primary px-5 py-2.5 tracking-widest">
            Lees verder
        </a>
    </div>
</article>
