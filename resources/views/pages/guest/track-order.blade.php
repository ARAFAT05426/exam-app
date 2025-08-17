<x-guest-layout>
    {{-- Breadcrumb --}}
    <x-common.breadcrumb :title="'Track Order'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Track Order']]" />

    <livewire:pages.guest.track-order.index />
</x-guest-layout>
