@props([
    'isOpen' => false,
    'title' => '',
    'class' => '',
])

@php
    $id = uniqid('accordion_');
@endphp

<div x-cloak x-data="{ open: @js($isOpen) }"
    {{ $attributes->merge(['class' => "$class border-0.5 rounded-xs overflow-hidden"]) }} role="region"
    aria-labelledby="{{ $id }}-header">
    <button @click="open = !open" :aria-expanded="open.toString()" :aria-controls="'{{ $id }}-content'"
        id="{{ $id }}-header" class="w-full flex justify-between items-center px-8 py-5 transition-all">
        <span :class="open ? '' : 'line-clamp-1'" class="h7 text-left">{{ $title }}</span>

        <svg :class="open ? '-rotate-180' : 'rotate-0'" class="size-5 transition-transform duration-300"
            viewBox="0 0 1024 1024" fill="currentColor">
            <path d="M903.232 256l56.768 50.432L512 768 64 306.432 120.768 256 512 659.072z" />
        </svg>
    </button>

    <div x-show="open" x-collapse id="{{ $id }}-content" class="overflow-hidden">
        <hr>
        <div class="px-8 py-3.5">
            {{ $slot }}
        </div>
    </div>
</div>
