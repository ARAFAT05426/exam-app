<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div x-data="{ fixed: false }" x-init="window.addEventListener('scroll', () => {
    fixed = window.scrollY > 250;
});">
    <livewire:header.partial.top />
    {{-- <hr> --}}

    <header :class="fixed ? 'fixed top-0 inset-x-0 bg-light z-50 animate-fade-in-down' : 'relative'"
        class="transition-all duration-300">
        <livewire:header.partial.middle />
        <hr class="" />
        <livewire:header.partial.bottom />
        <hr>
    </header>
</div>
