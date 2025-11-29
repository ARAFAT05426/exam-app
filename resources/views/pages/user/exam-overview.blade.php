<x-user-layout :title="'My Exams'" :breadcrumbs="[
    ['label' => 'Home', 'url' => route('home')],
    ['label' => 'User Panel', 'url' => route('user.dashboard.index')],
    ['label' => 'My Exams'],
]">
    <livewire:pages.user.exam.overview :package="$package" />
</x-user-layout>
