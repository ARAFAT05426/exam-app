<?php

use Livewire\Volt\Component;

new class extends Component {}; ?>

<div class="container flex-between items-center py-2.5 gap-5 z-50">
    <x-common.application-logo href="{{ route('home') }}" class="max-w-14 h-auto text-primary" />

    <livewire:header.partial.search-bar />

    <!-- Cart Icon with Item Count -->
    <button x-data @click="$store.cart.toggle()" class="relative opacity-75 hover:text-primary transition-all">
        <x-icons.bag class="size-8" />
        <livewire:count />
    </button>
</div>
