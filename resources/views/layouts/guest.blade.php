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
        href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    <!-- Styles -->
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>

<body class="bg-light font-josefin_sans antialiased">
    <!-- Header -->
    <livewire:header.index />

    <!-- Main Content -->
    <main class="pb-20"> <!-- Add padding bottom to prevent content being hidden behind bottom bar -->
        {{ $slot }}
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Bottom Navigation Bar -->
    <nav class="fixed inset-x-0 bottom-0 bg-light border-t-0.25 md:hidden z-10">
        <div class="grid {{ request()->routeIs('products.index') ? 'grid-cols-5' : 'grid-cols-4' }} h-16">
            @php
                $items = [
                    [
                        'name' => 'Home',
                        'url' => route('home'),
                        'icon' =>
                            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>',
                    ],
                    [
                        'name' => 'Shop',
                        'url' => route('products.index'),
                        'icon' =>
                            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/></svg>',
                    ],
                ];

                // Add filter button only on products page
                if (request()->routeIs('products.index')) {
                    $items[] = [
                        'name' => 'Filter',
                        'type' => 'filter',
                        'icon' =>
                            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z"></path></svg>',
                    ];
                }

                $items = array_merge($items, [
                    [
                        'name' => 'Contact',
                        'url' => route('contact'),
                        'icon' =>
                            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
                    ],
                    [
                        'name' => auth()->check() ? explode(' ', auth()->user()->name)[0] : 'Login',
                        'url' => auth()->check() ? route('dashboard.index') : route('login'),
                        'icon' =>
                            '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
                    ],
                ]);
            @endphp

            @foreach ($items as $item)
                @if (isset($item['type']) && $item['type'] === 'filter')
                    <button x-data="{}" @click="$store.filter?.toggle()"
                        class="flex flex-col items-center justify-center py-2 px-3 transition-colors duration-200"
                        :class="$store.filter?.showFilters ? 'text-primary' : 'text-gray-500 hover:text-primary'"
                        aria-label="Toggle filters">
                        <div class="mb-1">
                            {!! $item['icon'] !!}
                        </div>
                        <span class="text-xs font-medium">{{ $item['name'] }}</span>
                    </button>
                @else
                    @php
                        $routeName = Route::currentRouteName();
                        $routePrefix = $routeName ? explode('.', $routeName)[0] : '';
                        $isActive = $routePrefix && str_contains($item['url'], $routePrefix);
                    @endphp

                    <a href="{{ $item['url'] }}"
                        class="flex flex-col items-center justify-center py-2 px-3 transition-colors duration-200 {{ $isActive ? 'text-primary' : 'text-gray-500 hover:text-primary' }}"
                        aria-label="{{ $item['name'] }}">
                        <div class="mb-1">
                            {!! $item['icon'] !!}
                        </div>
                        <span class="text-xs font-medium">{{ $item['name'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>
    </nav>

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

    <script>
        function toggleFilters() {
            // Dispatch Alpine.js event to toggle filters
            if (typeof Alpine !== 'undefined') {
                document.querySelector('[x-data]').__x.$data.showFilters = !document.querySelector('[x-data]').__x.$data
                    .showFilters;
            }
        }
    </script>
</body>

</html>
