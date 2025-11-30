<x-user-layout :title="'Exams Overview'" :breadcrumbs="[
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'User Panel', 'url' => route('user.dashboard.index')],
    ['label' => 'My Exams'],
]">
    <livewire:pages.user.exams.overview :package="$package" />
</x-user-layout>
