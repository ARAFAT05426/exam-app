{{-- resources/views/pages/guest/blogs/show.blade.php --}}

<x-guest-layout :meta="$blog ?? null">
    <div>

        {{-- Pass the blog model to the Livewire component --}}
        <livewire:pages.guest.blogs.show :blog="$blog" />
</x-guest-layout>
