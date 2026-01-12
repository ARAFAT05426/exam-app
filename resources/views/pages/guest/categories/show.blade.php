<x-guest-layout :meta="$page ?? null">
    <div>
        {{-- Dynamic Breadcrumb --}}
        {{-- <x-common.breadcrumb :title="Str::limit($blog->title, 35)" :items="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Blog', 'url' => route('blogs.index')],
            ['label' => Str::limit($blog->title, 35)],
        ]" /> --}}

        <livewire:sections.categories.pricings :category="$category" />
</x-guest-layout>
