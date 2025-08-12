@props(['option', 'level' => 0])

@php
    $hasChildren = !empty($option['children']);
@endphp

<div x-data="{ show: false }" class="w-full">
    <div class="flex items-center justify-between px-5 py-1.5 cursor-pointer hover:bg-primary/25 hover:text-primary"
        @click="
            @if ($hasChildren) show = !show
            @else
                $dispatch('input', '{{ $option['value'] }}');
                select(@js($option['value']), @js($option['label'])); @endif
        "
        :class="{ 'bg-primary text-white font-semibold': selectedValue === @js($option['value']) }"
        style="padding-left: {{ 1.25 + $level * 1.25 }}rem;">
        <span>{{ $option['label'] }}</span>
        @if ($hasChildren)
            <svg :class="{ 'rotate-90': show }" class="w-3 h-3 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        @endif
    </div>

    @if ($hasChildren)
        <div x-show="show" x-transition>
            @foreach ($option['children'] as $child)
                <x-fields.option :option="$child" :level="$level + 1" />
            @endforeach
        </div>
    @endif
</div>
