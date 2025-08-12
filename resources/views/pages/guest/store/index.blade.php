<x-guest-layout>
    {{-- Breadcrumb --}}
    <x-breadcrumb :title="'Products'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Products']]" />

    {{-- Main Content --}}

    <livewire:pages.guest.store.index />
</x-guest-layout>
