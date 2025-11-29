<x-guest-layout>
    <x-common.breadcrumb :title="'Checkout'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Checkout']]" />

    <livewire:pages.guest.checkout :package="$package" :setting="$site_setting" />
</x-guest-layout>
