<x-user-layout :title="'Subscription Details'" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Subscription Details']]">
    <livewire:pages.user.subscriptions.show :subscription="$subscription" />
</x-user-layout>
