{{-- resources/views/components/fields/date-time-field.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'placeholder' => 'Select date and time...',
    'required' => false,
    'error' => '',
    'class' => '',
    'time' => false,
])

@php
    $inputId = $id ?: ($name ?: 'input-' . uniqid());
    $bind = $model ? "wire:model.defer={$model}" : '';
    $borderClass = $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]';
    $type = $time ? 'datetime-local' : 'date';
@endphp

<div class="flex flex-col w-full gap-1.5 {{ $class }}">
    @if ($label)
        <label for="{{ $inputId }}" class="text-base font-medium tracking-wide lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative group">
        <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $type }}"
            placeholder="{{ $placeholder }}" {{ $required ? 'required' : '' }} {!! $bind !!}
            class="w-full px-5 py-3.5 pr-12 text-sm bg-transparent border rounded-xs outline-none cursor-pointer uppercase focus:ring-0 focus:border-primary {{ $borderClass }}"
            onclick="this.showPicker()" />

        <div
            class="absolute inset-y-0 right-0 flex items-center pr-2.5 pointer-events-none opacity-50 group-hover:opacity-100 transition-opacity">
            <svg class="size-5" fill="currentColor" viewBox="0 0 48 48">
                <path
                    d="M38,4V0h-4v4H14V0h-4v4H0v11.9v4V48h48V19.9v-4V4H38z M44,44H4V19.9h40V44z M4,15.9V8h6v4h4V8h20v4h4V8h6v7.9H4z" />
                <rect height="6" width="6" x="7.5" y="24" />
                <rect height="6" width="6" x="16.667" y="24" />
                <rect height="6" width="6" x="25.583" y="24" />
                <rect height="6" width="6" x="34.5" y="24" />
                <rect height="6" width="6" x="7.5" y="33" />
                <rect height="6" width="6" x="16.667" y="33" />
                <rect height="6" width="6" x="25.583" y="33" />
                <rect height="6" width="6" x="34.5" y="33" />
            </svg>
        </div>
    </div>

    @if ($error)
        <p class="mt-1 text-xs text-red-500">{{ $error }}</p>
    @endif
</div>

<style>
    /* Hide default date/time picker indicators */
    input[type="date"]::-webkit-calendar-picker-indicator,
    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: auto;
        height: auto;
        color: transparent;
        background: transparent;
        cursor: pointer;
    }

    /* Remove inner spin buttons */
    input[type="date"]::-webkit-inner-spin-button,
    input[type="datetime-local"]::-webkit-inner-spin-button {
        display: none;
    }

    /* Firefox support */
    input[type="date"],
    input[type="datetime-local"] {
        -moz-appearance: textfield;
    }
</style>
