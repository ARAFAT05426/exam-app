{{-- resources/views/pages/guest/blogs/show.blade.php --}}

<x-guest-layout :meta="$blog">
    <div>
        {{-- Dynamic Breadcrumb --}}
        <x-common.breadcrumb :title="Str::limit($blog->title, 35)" :items="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Blog', 'url' => route('blogs.index')],
            ['label' => Str::limit($blog->title, 35)],
        ]" />

        {{-- Pass the blog model to the Livewire component --}}
        <livewire:pages.guest.blogs.show :blog="$blog" />
</x-guest-layout>
