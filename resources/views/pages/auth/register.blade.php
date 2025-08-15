<x-user-layout>
    <x-breadcrumb :title="'Register'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Sign Up']]" />

    <livewire:pages.auth.register />
</x-user-layout>
