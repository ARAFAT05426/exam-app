{{-- resources/views/components/stat-card.blade.php --}}

@props([
    'title' => '',
    'value' => 0,
    'icon' => '',
    'trend' => null,
    'class' => 'border-0.25',
    'iconClass' => 'bg-primary',
    'description' => '',
    'dir' => 'start',
])

@php
    $numericValue = is_numeric($value) ? (int) $value : 0;
@endphp

<div class="{{ $class }} relative flex items-center gap-4 p-5 md:p-8 rounded-xs overflow-hidden"
    x-data="{
        currentValue: 0,
        targetValue: {{ $numericValue }},
        animationDuration: 3500
    }" x-init="if (targetValue > 0) {
        const startTime = Date.now();
        const animate = () => {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / animationDuration, 1);
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            currentValue = Math.floor(targetValue * easeOutQuart);
            if (progress < 1) { requestAnimationFrame(animate); } else { currentValue = targetValue; }
        };
        animate();
    }">

    @if ($dir === 'start')
        <div class="flex-shrink-0 size-20 flex items-center justify-center rounded-sm {{ $iconClass }}">
            {!! $icon !!}
        </div>
    @endif

    <div class="flex-1 space-y-0.5">
        <h3 class="h7 font-montserrat">{{ $title }}</h3>
        <p class="flex items-center h6">
            <span x-text="currentValue.toLocaleString()"></span>
        </p>
        <div class="flex items-center gap-1.5 text-xxs tracking-wider opacity-75">
            @if ($trend)
                <span class="text-sm font-medium">{!! $trend !!}</span>
            @endif
            {{ $description }}
        </div>
    </div>

    @if ($dir === 'end')
        <div class="flex-shrink-0 size-20 flex items-center justify-center rounded-sm {{ $iconClass }}">
            {!! $icon !!}
        </div>
    @endif
</div>
