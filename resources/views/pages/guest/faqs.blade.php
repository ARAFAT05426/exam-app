<x-user-layout>
    <x-breadcrumb :title="'FAQs'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'FAQs']]" />

    <livewire:pages.guest.faqs.index />
</x-user-layout>
