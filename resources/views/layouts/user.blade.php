@props([
    'meta' => null,
    'title' => null,
    'breadcrumbs' => [],
])


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Core Meta Tags -->
    <title>{{ $meta?->meta_title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $meta?->meta_description ?? config('app.description', '') }}">
    <meta name="keywords" content="{{ $meta?->meta_keywords ?? '' }}">
    <meta name="author" content="{{ $site_setting->site_name ?? config('app.name') }}">
    <meta name="robots" content="{{ $meta?->meta_robots ?? 'index,follow' }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ $meta?->canonical_url ?? url()->current() }}">

    <!-- Favicon -->
    @if ($site_setting?->favicon_path)
        <link rel="icon" type="image/png" href="{{ Storage::url($site_setting->favicon_path) }}">
        <link rel="apple-touch-icon" href="{{ Storage::url($site_setting->favicon_path) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @endif

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="{{ $meta?->og_type ?? 'website' }}">
    <meta property="og:title" content="{{ $meta?->og_title ?? ($meta?->meta_title ?? $site_setting->site_name) }}">
    <meta property="og:description" content="{{ $meta?->og_description ?? ($meta?->meta_description ?? '') }}">
    <meta property="og:url" content="{{ $meta?->canonical_url ?? url()->current() }}">
    <meta property="og:site_name" content="{{ $site_setting->site_name ?? config('app.name') }}">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">
    @if ($meta?->og_image)
        <meta property="og:image" content="{{ Storage::url($meta->og_image) }}">
        <meta property="og:image:type" content="image/{{ pathinfo($meta->og_image, PATHINFO_EXTENSION) }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="{{ $meta?->twitter_card ?? 'summary_large_image' }}">
    <meta name="twitter:title"
        content="{{ $meta?->twitter_title ?? ($meta?->og_title ?? ($meta?->meta_title ?? $site_setting->site_name)) }}">
    <meta name="twitter:description"
        content="{{ $meta?->twitter_description ?? ($meta?->og_description ?? ($meta?->meta_description ?? '')) }}">
    @if ($meta?->twitter_image || $meta?->og_image)
        <meta name="twitter:image" content="{{ Storage::url($meta?->twitter_image ?? $meta->og_image) }}">
    @endif

    <!-- Styles -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (!empty($site_setting?->schema_markup))
        @php
            $schema = $site_setting->schema_markup;
            $json = is_string($schema) && (json_decode($schema) && json_last_error() === JSON_ERROR_NONE);
        @endphp

        @if ($json)
            <script type="application/ld+json">
{!! json_encode(json_decode($schema), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
            </script>
        @else
            {!! $schema !!}
        @endif
    @endif

    @stack('head')
    @stack('styles')

    {!! $site_setting?->custom_head_scripts !!}
    {!! $meta?->head_scripts !!}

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

</head>

@php
    $sections = require resource_path('views/items/user-sidebar-items.php');
@endphp

<body class="bg-surface antialiased"
    style="font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">

    <livewire:header.index />

    @if (!empty($breadcrumbs))
        <x-common.breadcrumb :title="$title ?? 'User Panel'" :items="$breadcrumbs" />
    @endif

    <main class="container py-8 sm:py-10 md:py-12 xl:py-16 grid grid-cols-1 md:grid-cols-[25%_75%] gap-5">

        {{-- Left Sidebar --}}
        <aside class="sticky top-32 h-fit bg-background p-5 space-y-3.5 rounded shadow-3d z-5">
            <div class="px-5 py-2.5">
                @php
                    $user = auth()->user();
                    $initials = $user ? strtoupper(substr($user->name ?? '', 0, 1)) : '';
                @endphp

                @if ($user)
                    <div class="flex items-center space-x-3">
                        <div class="px-5 py-2.5 h5 font-bold bg-primary text-white rounded-xs">
                            {{ $initials }}
                        </div>
                        <div class="space-y-0.5">
                            <h4 class="h7 font-semibold line-clamp-1">{{ $user->name }}</h4>
                            <p class="des line-clamp-1 italic">{{ $user->email }}</p>
                        </div>
                    </div>
                @else
                    <p class="des line-clamp-1 italic">Guest User</p>
                @endif
            </div>

            <div class="pt-2.5 space-y-1.5">
                @foreach ($sections as $item)
                    @php
                        $active = request()->url() === $item['path'];
                    @endphp
                    <a href="{{ $item['path'] }}"
                        class="px-5 py-2.5 flex items-center gap-2.5 rounded-sm
               {{ $active ? 'bg-primary text-white' : 'hover:bg-primary/25 hover:text-primary' }}">
                        <span class="-mt-0.5">
                            {!! $item['icon'] !!}
                        </span>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 flex items-center gap-2.5 rounded hover:bg-red-500 hover:text-white text-red-600 w-full text-left">
                        <span class="-mt-0.5">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                            </svg>
                        </span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{ $slot }}
    </main>

    <x-footer />

    <livewire:alert />

    @livewireScripts
    @stack('scripts')
</body>

</html>
