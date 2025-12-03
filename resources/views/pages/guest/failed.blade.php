<x-guest-layout>
    <x-common.breadcrumb :title="'Payment Failed'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Payment Failed']]" />

    <livewire:pages.guest.failed />
</x-guest-layout>
