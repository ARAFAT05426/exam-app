{{-- resources/views/components/fields/text-field.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'type' => 'text',
    'placeholder' => 'Enter text...',
    'required' => false,
    'autofocus' => false,
    'autocomplete' => null,
    'error' => '',
    'class' => '',
])

@php
    $inputId = $id ?: ($name ?: 'input-' . uniqid());
    $bind = $model ? "wire:model.defer={$model}" : '';
    $borderClass = $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]';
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

    <input id="{{ $inputId }}" name="{{ $name }}" type="{{ $type }}" placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }} {{ $autofocus ? 'autofocus' : '' }}
        {{ $autocomplete ? "autocomplete={$autocomplete}" : '' }} {!! $bind !!}
        class="w-full px-3.5 py-2.5 text-sm bg-transparent border rounded-xs outline-none focus:ring-0 focus:border-primary-500 {{ $borderClass }}" />

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
