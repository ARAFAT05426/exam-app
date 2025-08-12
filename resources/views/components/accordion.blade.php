@props([
    'isOpen' => false,
    'title' => '',
    'class' => '', // Add this line to define the class prop with a default empty string
])
@php
    $id = uniqid('accordion_');
@endphp

<div x-data="{ open: @js($isOpen) }" {{ $attributes->merge(['class' => "$class border-0.5 rounded-xs overflow-hidden"]) }}
    role="region" aria-labelledby="{{ $id }}-header">
    <button @click="open = !open" :aria-expanded="open.toString()" :aria-controls="'{{ $id }}-content'"
        id="{{ $id }}-header" class="w-full flex justify-between items-center px-5 py-3 transition-all">
        <span class="h7 text-left">{{ $title }}</span>
        <svg :class="open ? '-rotate-180' : 'rotate-0'" class="size-3.5 transition-transform duration-300"
            viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M19,8a1,1,0,0,0-1,1v7.59L5.71,4.29A1,1,0,0,0,4.29,5.71L16.59,18H9.1a1,1,0,0,0,0,2H19a1,1,0,0,0,1-1V9A1,1,0,0,0,19,8Z">
            </path>
        </svg>
    </button>

    <div x-show="open" y-transition id="{{ $id }}-content" class="overflow-hidden">
        <hr>
        <div class="px-5 py-2.5 des">
            {{ $slot }}
        </div>
    </div>
</div>
