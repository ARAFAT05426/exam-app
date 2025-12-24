<?php
use Livewire\Volt\Component;

new class extends Component {
    public array $items = [];

    public function mount(): void
    {
        $this->items = require resource_path('views/items/nav-items.php');
    }

    private function current(string $url): bool
    {
        return url()->current() === $url;
    }
}; ?>

<section x-cloak x-data="{ open: false, scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 100 })" class="relative">

    <header class="w-full bg-background transition-all duration-300 z-5"
        :class="{ 'fixed inset-x-0 top-0 bg-opacity-75 backdrop-blur-xl shadow-md animate-fade-in-down': scrolled }">

        <nav class="container flex items-center justify-between gap-3.5 py-1.5 transition-all duration-300">

            <a href="{{ route('home') }}" class="logo-link">
                <x-common.application-logo class="h-14 sm:h-16 md:h-20 lg:h-24 w-auto p-1 text-primary shrink-0" />
            </a>

            <div class="flex items-center gap-5 lg:gap-8">
                <ul class="hidden lg:flex items-center gap-3.5 lg:gap-5">
                    @foreach ($items as $item)
                    <li class="uppercase">
                        <a href="{{ $item['url'] }}"
                            class="{{ $this->current($item['url']) ? 'font-bold text-primary' : 'font-semibold hover:text-primary' }}">
                            {{ $item['name'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Auth Button --}}
            @auth
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.index') }}" class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Mijn profiel
            </a>
            @else
            <a href="{{ route('user.dashboard.index') }}"
                class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Mijn profiel
            </a>
            @endif
            @else
            <a href="{{ route('login') }}" class="hidden lg:inline-block btn-primary px-8 py-3.5 rounded-sm">
                Inloggen
            </a>
            @endauth

            <button class="lg:hidden px-2 py-px border rounded-xs" @click="open = !open">
                ☰
            </button>

        </nav>

        <hr>
    </header>

    <div x-show="open" x-cloak>
        <livewire:header.partial.mobile-navigation :items="$items" />
    </div>
</section>