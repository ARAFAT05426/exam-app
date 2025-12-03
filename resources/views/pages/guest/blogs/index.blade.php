<x-guest-layout :page="$page">
    <!-- Dynamic Breadcrumb -->
    <x-common.breadcrumb :title="'Blogs'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Blog']]" />
    @if (!empty($page?->content))
        <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
            <div class="container">
                <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                    {!! $page->content !!}
                </article>
            </div>
        </section>
    @endif
    <livewire:pages.guest.blogs.index />
    @if (!empty($page?->secondary_content))
        <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
            <div class="container">
                <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                    {!! $page->secondary_content !!}
                </article>
            </div>
        </section>
    @endif
</x-guest-layout>
