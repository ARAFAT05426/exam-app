{{-- resources/views/components/fields/numeric-field.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '',
    'error' => '',
    'min' => null,
    'max' => null,
    'step' => null,
    'placeholder' => 'Enter number...',
    'required' => false,
    'class' => '',
])

@php
    $inputId = $id ?: ($name ?: 'number-' . uniqid());
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}">
    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <input id="{{ $inputId }}" name="{{ $name }}" type="number" value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}" @if ($min !== null) min="{{ $min }}" @endif
        @if ($max !== null) max="{{ $max }}" @endif
        @if ($step !== null) step="{{ $step }}" @endif
        @if ($required) required @endif {!! $model ? "wire:model.defer={$model}" : '' !!}
        class="w-full px-3.5 py-2.5 text-sm bg-transparent border rounded-xs outline-none focus:ring-0 focus:border-primary-500
               {{ $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]' }}" />

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
