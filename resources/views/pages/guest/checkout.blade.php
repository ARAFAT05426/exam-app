<x-guest-layout>
    <x-breadcrumb :title="'Checkout'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Checkout']]" />

    <livewire:pages.guest.checkout />
</x-guest-layout>
