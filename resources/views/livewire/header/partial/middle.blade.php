<?php

use Livewire\Volt\Component;

new class extends Component {}; ?>

<div class="container flex-between items-center py-2 gap-5 z-[100]">
    <x-common.application-logo href="{{ route('home') }}" class="max-w-14 h-auto text-primary" />

    <div class="w-full max-w-60 md:max-w-sm">
        <form class="flex items-center border-0.25 rounded-full">
            <input
                class="w-full pl-5 py-2 md:py-2.5 text-sm md:text-base bg-transparent outline-none border-none focus:ring-0 rounded-l-full"
                type="text" name="search"placeholder="Search for product..." />
            <button class="px-2.5 border-l-0.25 rounded-r-full hover:text-primary">
                <svg class="w-8 h-5 -ml-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
        </form>
    </div>

    <!-- Cart Icon with Item Count -->
    <button x-data @click="$store.cart.toggle()" class="relative opacity-75 hover:text-primary transition-all">
        <x-icons.bag class="size-8" />
        <livewire:count />
    </button>
</div>
