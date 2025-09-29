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

@php
    $sections = require resource_path('views/items/user-sidebar-items.php');
@endphp

<body class="bg-light font-josefin_sans antialiased">
    <!-- Header -->
    <livewire:header.index />
    <x-common.breadcrumb :title="'User Panel'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Dashboard']]" />
    <!-- Main Content -->
    <main class="container grid grid-cols-1 md:grid-cols-[25%_75%] gap-6 py-6">
        {{-- Sidebar --}}
        <aside class="h-fit p-5 space-y-3.5 border-0.25 rounded-xs">
            @php
                $user = auth()->user();
                $initials = $user ? strtoupper(substr($user->name ?? '', 0, 1)) : '';
            @endphp

            @if ($user)
                <div class="flex items-center space-x-3">
                    <div class="px-5 py-3.5 h5 bg-primary text-white rounded-xs">
                        {{ $initials }}
                    </div>
                    <div class="space-y-0.5">
                        <h4 class="h5 font-montserrat line-clamp-1">{{ $user->name }}</h4>
                        <p class="des line-clamp-1 italic">{{ $user->email }}</p>
                    </div>
                </div>
            @else
                <p class="des line-clamp-1 italic">Guest User</p>
            @endif

            <div class="pt-2.5 space-y-2.5">
                @foreach ($sections as $item)
                    @php
                        $isActive = request()->url() === $item['path'];
                    @endphp
                    <a href="{{ $item['path'] }}"
                        class="px-5 py-3.5 flex items-center gap-2.5 rounded-xs
                   {{ $isActive ? 'bg-primary text-white' : 'hover:bg-primary/25 hover:text-primary' }}">
                        <span class="-mt-0.5">
                            {!! $item['icon'] !!}
                        </span>
                        <span>{{ $item['title'] }}</span>
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-3.5 flex items-center gap-2.5 rounded-xs hover:bg-red-500 hover:text-white text-red-600 w-full text-left">
                        <!-- Optional logout icon -->
                        <span class="-mt-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                            </svg>
                        </span>
                        <span>Logout</span>
                    </button>
                </form>

            </div>


        </aside>

        {{-- Main Content --}}
        <section>
            {{ $slot }}
        </section>
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- WhatsApp Chat Button -->
    @if ($site_setting->whatsapp_number)
        <x-whatsapp-chat :number="$site_setting->whatsapp_number" />
    @endif

    <!-- Modals & Components -->
    <livewire:cart />
    <livewire:alert />

    <!-- Scripts -->
    @livewireScripts
    @stack('scripts')
</body>

</html>
