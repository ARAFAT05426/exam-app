<x-guest-layout>
    <x-common.breadcrumb :title="'FAQs'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'FAQs']]" />

    <livewire:pages.guest.faqs.index />
</x-guest-layout>
