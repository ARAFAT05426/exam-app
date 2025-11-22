<x-guest-layout>
    <x-common.breadcrumb :title="'About Us'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'About Us']]" />
    <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
        <div class="container">
            <img class="w-full" src="/images/about-us.png" alt="about-us">
            <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                {!! $page->content !!}
            </article>
        </div>
    </section>
    <livewire:sections.guest.welcome.what-you-get />
</x-guest-layout>
