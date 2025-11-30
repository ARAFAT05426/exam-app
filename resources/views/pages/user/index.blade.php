<x-user-layout :title="'User Dashboard'" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'User Panel']]">
    <livewire:pages.user.index />
</x-user-layout>
