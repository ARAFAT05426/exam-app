<?php
// Main Header Component (responsive)
use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div x-data="{
    fixed: false,
    mobileOpen: false
}" x-init="window.addEventListener('scroll', () => {
    fixed = window.scrollY > 250;
});" @resize.window="if (window.innerWidth >= 768) mobileOpen = false">

    <livewire:header.partial.top />

    <header :class="fixed ? 'fixed top-0 inset-x-0 bg-light z-5 animate-fade-in-down shadow-lg' : 'relative'"
        class="transition-all duration-300">
        <livewire:header.partial.middle />
        <hr class="hidden md:block" />
        <livewire:header.partial.bottom />

        <!-- Mobile Menu Toggle -->
        <div class="md:hidden border-t">
            <div class="container py-3">
                <button @click="mobileOpen = !mobileOpen" class="flex items-center justify-between w-full text-left">
                    <span class="font-medium">Menu</span>
                    <svg class="w-5 h-5 transition-transform duration-200" :class="mobileOpen ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-5" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-5" class="md:hidden bg-light border-t shadow-lg">
            <livewire:header.partial.mobile-menu />
        </div>

        <hr class="hidden md:block">
    </header>
</div>
