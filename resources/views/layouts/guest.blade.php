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
    <meta name="author" content="{{ $site_setting->site_name }}">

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
    <meta property="og:site_name" content="{{ $site_setting->site_name ?? '' || '' }}">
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
    @if ($meta?->twitter_image ?? $meta?->og_image)
        <meta name="twitter:image" content="{{ Storage::url($meta?->twitter_image ?? $meta->og_image) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>

<body class="bg-light font-inter antialiased">
    <!-- Header -->
    <livewire:header.index />

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- WhatsApp Chat Button -->
    @if ($site_setting->whatsapp_number)
        <x-whatsapp-chat :number="$site_setting->whatsapp_number" />
    @endif
    <!-- Modals & Components -->
    <livewire:cart />
    <livewire:search />
    <livewire:alert />

    <!-- Scripts -->
    @livewireScripts
    @stack('scripts')
</body>

</html>
