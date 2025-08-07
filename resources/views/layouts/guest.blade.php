@props(['meta']);

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>{{ $meta->meta_title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $meta->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $meta->meta_keywords ?? '' }}">

    <!-- Dynamic Meta Tags -->
    {{-- @if ($site_setting->favicon_path)
        <link rel="icon" href="{{ asset('storage/' . $site_setting->favicon_path) }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('storage/' . $site_setting->favicon_path) }}" type="image/x-icon">
    @endif --}}

    <link rel="icon" href="http://localhost:5426/storage/favicons/hcgUyCOzt8ZVg0ReZnhkik3TKPmwijyW2ObocBzo.png"
        type="image/png">
    <link rel="shortcut icon" href="http://localhost:5426/storage/favicons/hcgUyCOzt8ZVg0ReZnhkik3TKPmwijyW2ObocBzo.png"
        type="image/png">


    <link rel="canonical" href="{{ $meta->canonical_url ?? url()->current() }}">

    <!-- Open Graph (Optional) -->
    <meta property="og:title" content="{{ $meta->og_title ?? ($meta->meta_title ?? '') }}">
    <meta property="og:description" content="{{ $meta->og_description ?? ($meta->meta_description ?? '') }}">
    @if (!empty($meta?->og_image))
        <meta property="og:image" content="{{ Storage::url($meta->og_image) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=playfair:ital,wght@0,400..700;1,400..700&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative min-h-screen bg-light font-josefin">
    <livewire:header.index />
    <main class="">
        {{ $slot }}
        <livewire:cart />
        <livewire:alert />
    </main>
    <x-footer />
    @livewireScripts
    @stack('scripts')
</body>

</html>
