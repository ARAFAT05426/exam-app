<x-guest-layout :page="$page">
    <!-- Dynamic Breadcrumb -->
    <x-common.breadcrumb :title="'Blogs'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Blog']]" />
    <livewire:pages.guest.blogs.index />
</x-guest-layout>
