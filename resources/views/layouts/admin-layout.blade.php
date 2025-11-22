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

    <!-- Scripts -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        :root {
            /* Brand Colors */
            --primary: {{ $site_setting->primary }};
            --primary-dark: {{ $site_setting->primary_dark }};
            --primary-hover: {{ $site_setting->primary_hover }};
            --primary-hover-dark: {{ $site_setting->primary_hover_dark }};
            --secondary: {{ $site_setting->secondary }};
            --secondary-dark: {{ $site_setting->secondary_dark }};
            --secondary-hover: {{ $site_setting->secondary_hover }};
            --secondary-hover-dark: {{ $site_setting->secondary_hover_dark }};
            --accent: {{ $site_setting->accent }};
            --accent-dark: {{ $site_setting->accent_dark }};

            /* Background Colors */
            --bg-primary: {{ $site_setting->bg_primary }};
            --bg-secondary: {{ $site_setting->bg_secondary }};
            --bg-primary-dark: {{ $site_setting->bg_primary_dark }};
            --bg-secondary-dark: {{ $site_setting->bg_secondary_dark }};
            --bg-overlay: {{ $site_setting->bg_overlay }};
            --bg-card: {{ $site_setting->bg_card }};
            --bg-card-dark: {{ $site_setting->bg_card_dark }};
            --bg-hover: {{ $site_setting->bg_hover }};
            --bg-hover-dark: {{ $site_setting->bg_hover_dark }};

            /* Text Colors */
            --text-primary: {{ $site_setting->text_primary }};
            --text-primary-hover: {{ $site_setting->text_primary_hover }};
            --text-primary-hover-dark: {{ $site_setting->text_primary_hover_dark }};
            --text-secondary: {{ $site_setting->text_secondary }};
            --text-primary-dark: {{ $site_setting->text_primary_dark }};
            --text-secondary-dark: {{ $site_setting->text_secondary_dark }};
            --text-disabled: {{ $site_setting->text_disabled }};

            /* Border Colors */
            --border-primary: {{ $site_setting->border_primary }};
            --border-secondary: {{ $site_setting->border_secondary }};
            --border-primary-dark: {{ $site_setting->border_primary_dark }};
            --border-secondary-dark: {{ $site_setting->border_secondary_dark }};
        }
    </style>
</head>

@php
    $sections = require resource_path('views/items/admin-sidebar-items.php');
@endphp

<body x-data="{ sidebarOpen: false }" class="flex h-screen bg-accent text-text-primary"
    style="font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
    <x-side-bar :sections="$sections" />
    <div class="flex-1 flex flex-col gap-1.5 mx-2.5 overflow-hidden">
        <header class="bg-bg-primary border-b-0.25 px-3.5 py-1.5 flex items-center gap-2.5">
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
        <footer class="mt-3.5 bg-bg-primary px-5 py-3.5 text-xs tracking-widest text-center rounded-t-sm shadow-sm">
            Crafted with ❤️ by <a classe="underline text-xxs" href="https://khan-05426.vercel.app">KHAN05426</a>
        </footer>
        @livewireScripts
        @stack('scripts')
    </div>
</body>

</html>
