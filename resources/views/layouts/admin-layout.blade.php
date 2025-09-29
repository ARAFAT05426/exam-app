<!-- resources/views/components/admin-layout.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }} Admin</title>

    <!-- Favicon -->
    @if ($site_setting?->favicon_path)
        <link rel="icon" type="image/png" href="{{ Storage::url($site_setting->favicon_path) }}">
        <link rel="apple-touch-icon" href="{{ Storage::url($site_setting->favicon_path) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

@php
    $sections = require resource_path('views/items/admin-sidebar-items.php');
@endphp

<body x-data="{ sidebarOpen: false }" class="flex h-screen bg-accent font-josefin_sans">
    <x-side-bar :sections="$sections" />
    <div class="flex-1 flex flex-col gap-1.5 mx-2.5 overflow-hidden">
        <header class="bg-light border-b px-5 py-3.5 flex items-center gap-2.5">
            <button class="md:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Toggle sidebar">
                <svg class="-mt-1 size-6" viewBox="0 0 24 24" fill="none">
                    <path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                </svg>
            </button>
            <h1 class="text-xl font-semibold">Admin Panel</h1>
            <div class="flex items-center space-x-4">
            </div>
        </header>

        <main class="flex-1 pb-1.5 overflow-y-auto">
            {{ $slot }}
            <livewire:alert />
        </main>
        <footer class="mt-3.5 bg-light px-5 py-3.5 text-xs tracking-widest text-center rounded-t-sm shadow-sm">
            Crafted with ❤️ by <a classe="underline text-xxs" href="https://khan-05426.vercel.app">KHAN05426</a>
        </footer>
        @livewireScripts
        @stack('scripts')
    </div>
</body>

</html>
