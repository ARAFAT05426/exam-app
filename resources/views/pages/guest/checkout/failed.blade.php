<x-guest-layout>
    <x-common.breadcrumb :title="'Order Failed'" :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Checkout', 'url' => route('checkout.index')],
        ['label' => 'Failed'],
    ]" />

    <livewire:pages.guest.checkout.failed />
</x-guest-layout>
