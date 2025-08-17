<x-guest-layout>
    {{-- Breadcrumb --}}
    <x-common.breadcrumb :title="'Order Successful'" :items="[
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Checkout', 'url' => route('checkout.index')],
        ['label' => 'Success'],
    ]" />

    {{-- Success Component --}}
    <livewire:pages.guest.checkout.success />
</x-guest-layout>
