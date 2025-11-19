<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component {
    public array $items = [];
    public array $categories = [];
    public bool $isOpen = false;
    public string $tab = 'menu'; // default tab

    public function mount(): void
    {
        $this->items = require resource_path('views/items/nav-items.php');
        $this->categories = require resource_path('views/items/category-items.php');
    }

    #[On('open-mobile-menu')]
    public function openMenu(): void
    {
        $this->isOpen = true;
    }

    #[On('close-mobile-menu')]
    public function closeMenu(): void
    {
        $this->isOpen = false;
    }

    public function switch(string $tab): void
    {
        $this->tab = $tab;
    }

    private function current(string $url): bool
    {
        return request()->is(ltrim($url, '/'));
    }
}; ?>

<!-- Mobile Menu Wrapper -->
<div class="md:hidden">
    <!-- Header Row -->
    <div class="container flex items-center justify-between py-3">
        <!-- Menu Toggle -->
        <button wire:click="openMenu" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="mobile-menu"
            class="flex items-center gap-2 px-4 py-2 border rounded-sm hover:bg-gray-50 transition-colors">
            <x-icons.menu class="size-5" aria-hidden="true" />
            <span class="text-sm font-medium">Menu</span>
        </button>

        <!-- Support Info -->
        <a href="tel:+1234567890" class="flex items-center gap-2 text-primary flex-shrink-0" aria-label="Call Support">
            <x-icons.phone class="size-5" aria-hidden="true" />
            <span class="text-sm md:text-base font-medium">Support</span>
        </a>
    </div>

    <!-- Overlay -->
    <div wire:click="closeMenu"
        class="fixed inset-0 bg-black/50 backdrop-blur transition-opacity duration-300 {{ $isOpen ? 'opacity-100' : 'opacity-0 pointer-events-none' }} z-40">
    </div>

    <!-- Slide-in Drawer -->
    <div id="mobile-menu" role="dialog" aria-modal="true"
        class="fixed top-0 left-0 h-screen w-4/5 max-w-sm flex flex-colbg-bg-primary shadow-xl transform transition-transform duration-300 ease-in-out {{ $isOpen ? 'translate-x-0' : '-translate-x-full' }} z-50">

        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-3.5 border-b">
            <a href="{{ route('home') }}">
                <x-common.application-logo class="h-12 sm:h-14 md:h-16 lg:h-20 w-auto text-primary shrink-0" />
            </a>
            <button wire:click="closeMenu" class="px-2.5 py-1 border rounded-full hover:bg-gray-50 transition"
                aria-label="Close menu">
                ✕
            </button>
        </div>

        <div class="flex items-center border-b-0.25">
            <button wire:click="switch('menu')"
                class="flex-1 py-2.5 border-r-0.25 text-center {{ $tab === 'menu' ? 'font-semibold bg-primary text-white' : '' }}">
                Menu
            </button>
            <button wire:click="switch('category')"
                class="flex-1 py-2.5 text-center {{ $tab === 'category' ? 'font-semibold bg-primary text-white' : '' }}">
                Categories
            </button>
        </div>

        <!-- Content -->
        <div class="pt-0.5 flex-1 flex flex-col overflow-y-auto">
            @if ($tab === 'menu')
                <nav class="flex-1 flex flex-col">
                    @foreach ($items as $item)
                        <a href="{{ $item['url'] }}" wire:click="closeMenu"
                            class="px-5 py-1.5 rounded-xs {{ $this->current($item['url']) ? 'font-medium bg-primary text-white' : 'hover:bg-primary hover:text-white' }} transition-all">
                            <span>{{ $item['name'] }}</span>
                        </a>
                    @endforeach
                </nav>
            @elseif ($tab === 'category')
                <nav class="flex-1 flex flex-col">
                    @foreach ($categories as $category)
                        <a href="{{ $category['url'] }}" wire:click="closeMenu"
                            class="px-5 py-1 rounded-xs {{ $this->current($category['url']) ? 'font-medium bg-primary text-white' : 'hover:bg-primary hover:text-white' }} transition-all">
                            <span>{{ $category['name'] }}</span>
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
        <div class="px-5 py-3.5 border-t">
            <a href="{{ route('login') }}" class="group flex items-center gap-2 transition-all duration-300">
                <x-icons.phone class="mt-0.5 size-8 group-hover:text-primary transition" aria-hidden="true" />
                <div class="text-left">
                    <h6 class="font-medium group-hover:text-primary transition">24/7 Support</h6>
                    <p class="text-xs text-opacity-75 transition">
                        Login or Register
                    </p>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Lock Scroll When Menu is Open -->
@if ($isOpen)
    <style>
        body {
            overflow: hidden;
        }
    </style>
@endif
