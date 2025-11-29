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
            /* Core Brand Colors */
            --primary: {{ $site_setting->primary }};
            --primary_dark: {{ $site_setting->primary_dark }};
            --primary_hover: {{ $site_setting->primary_hover }};

            --secondary: {{ $site_setting->secondary }};
            --secondary_dark: {{ $site_setting->secondary_dark }};
            --secondary_hover: {{ $site_setting->secondary_hover }};

            --accent: {{ $site_setting->accent }};
            --accent_dark: {{ $site_setting->accent_dark }};
            --accent_hover: {{ $site_setting->accent_hover }};

            --neutral: {{ $site_setting->neutral }};
            --neutral_dark: {{ $site_setting->neutral_dark }};
            --neutral_hover: {{ $site_setting->neutral_hover }};

            /* Background Colors */
            --background: {{ $site_setting->background }};
            --surface: {{ $site_setting->surface }};
            --surface_alt: {{ $site_setting->surface_alt }};
            --overlay: {{ $site_setting->overlay }};

            --card: {{ $site_setting->card }};
            --card_dark: {{ $site_setting->card_dark }};
            --card_hover: {{ $site_setting->card_hover }};

            /* Text Colors */
            --text_primary: {{ $site_setting->text_primary }};
            --text_primary_dark: {{ $site_setting->text_primary_dark }};
            --text_secondary: {{ $site_setting->text_secondary }};
            --text_secondary_dark: {{ $site_setting->text_secondary_dark }};
            --text_disabled: {{ $site_setting->text_disabled }};

            /* Border Colors */
            --border: {{ $site_setting->border }};
            --border_dark: {{ $site_setting->border_dark }};
            --border_hover: {{ $site_setting->border_hover }};
        }
    </style>

    @if ($site_setting?->custom_css)
        <style>
            {!! $site_setting->custom_css !!}
        </style>
    @endif

</head>

@php
    $sections = require resource_path('views/items/admin-sidebar-items.php');
@endphp

<body x-data="{ sidebarOpen: false }" class="flex h-screen bg-surface text-text_primary"
    style="font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
    <x-side-bar :sections="$sections" />
    <div class="flex-1 flex flex-col gap-1.5 mx-2.5 overflow-hidden">
        <header class="bg-background border-b-0.25 px-3.5 py-1.5 flex items-center gap-2.5">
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
        <footer class="mt-3.5 bg-background px-5 py-3.5 text-xs tracking-widest text-center rounded-t-sm shadow-sm">
            Crafted with ❤️ by <a classe="underline text-xxs" href="https://khan-05426.vercel.app">KHAN05426</a>
        </footer>
    </div>
    @livewireScripts
    @stack('scripts')
    {!! $site_setting?->custom_body_scripts !!}
    {!! $site_setting?->custom_footer_scripts !!}
    {!! $site_setting?->custom_js !!}
</body>

</html>
