@props(['meta' => null])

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

<body class="bg-bg-primary text-text-primary antialiased"
    style="font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
    <!-- Header -->
    <livewire:header.index />

    <!-- Main Content -->
    {{ $slot }}

    <!-- Footer -->
    <x-footer />

    <!-- Modals & Components -->
    <livewire:alert />

    <!-- Scripts -->
    @livewireScripts
    @stack('scripts')

    {!! $site_setting?->custom_body_scripts !!}
    {!! $meta?->body_scripts !!}
</body>


</html>
