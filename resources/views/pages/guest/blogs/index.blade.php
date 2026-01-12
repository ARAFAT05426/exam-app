<x-guest-layout :meta="$page ?? null">
    <!-- Dynamic Breadcrumb -->
    @if (!empty($page?->content))
        <div class="container">
            <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                {!! $page->content !!}
            </article>
        </div>
    @endif
    <livewire:pages.guest.blogs.index />
    @if (!empty($page?->secondary_content))
        <div class="container">
            <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                {!! $page->secondary_content !!}
            </article>
        </div>
    @endif
</x-guest-layout>