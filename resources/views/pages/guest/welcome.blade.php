<x-guest-layout :meta="$page">
    <livewire:sections.welcome.hero-section />

    <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
        <div class="container">
            <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                {!! $page->content !!}
            </article>
        </div>
    </section>

    <livewire:sections.welcome.categories />

    <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
        <div class="container">
            <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                {!! $page->secondary_content !!}
            </article>
        </div>
    </section>
    <livewire:sections.welcome.faqs />
    <livewire:sections.welcome.reviews />
    <livewire:sections.welcome.blogs />
</x-guest-layout>
