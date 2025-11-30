<x-user-layout :title="'Results'" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Results']]">
    <livewire:pages.user.results.show :attempt="$attempt" />
</x-user-layout>
