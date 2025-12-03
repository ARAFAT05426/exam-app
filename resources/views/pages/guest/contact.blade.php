<x-guest-layout :meta="$page ?? null">
    <x-common.breadcrumb :title="'Contact  Us'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Contact']]" />
    @if (!empty($page?->content))
        <section class="py-6 sm:py-8 md:py-10 lg:py-12 xl:py-16">
            <div class="container">
                <article class="prose prose-sm sm:prose-base md:prose-lg max-w-none">
                    {!! $page->content !!}
                </article>
            </div>
        </section>
    @endif
    <livewire:pages.guest.contact />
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
