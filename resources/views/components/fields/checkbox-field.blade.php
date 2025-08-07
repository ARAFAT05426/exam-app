{{-- resources/views/components/fields/checkbox-field.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'value' => '',
    'model' => null,
    'checked' => false,
    'required' => false,
    'error' => '',
    'class' => '',
    'options' => [], // For checkbox group
    'inline' => false, // Display options inline
])

@php
    $inputId = $id ?: ($name ?: 'input-' . uniqid());
    $bind = $model ? "wire:model.defer={$model}" : '';
    $borderClass = $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]';
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}">
    @if ($label && empty($options))
        <label class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    @if (!empty($options))
        @if ($label)
            <p class="font-medium tracking-wide text-sm lg:text-base mb-2">
                {{ $label }}
                @if ($required)
                    <span class="text-red-500">*</span>
                @endif
            </p>
        @endif

        <div class="space-y-2 @if ($inline) flex flex-wrap gap-4 @endif">
            @foreach ($options as $key => $optionLabel)
                <div class="flex items-center">
                    <input id="{{ $inputId }}-{{ $key }}" name="{{ $name }}[]" type="checkbox"
                        value="{{ $key }}" {{ $required ? 'required' : '' }} {!! $bind !!}
                        @if (is_array($value) && in_array($key, $value)) checked @endif
                        class="h-4 w-4 text-primary-500 focus:ring-primary-500 rounded {{ $borderClass }}" />
                    <label for="{{ $inputId }}-{{ $key }}" class="ml-2 text-sm text-gray-700">
                        {{ $optionLabel }}
                    </label>
                </div>
            @endforeach
        </div>
    @else
        <div class="flex items-center">
            <input id="{{ $inputId }}" name="{{ $name }}" type="checkbox" value="{{ $value }}"
                {{ $required ? 'required' : '' }} {!! $bind !!}
                @if ($checked) checked @endif
                class="h-4 w-4 text-primary-500 focus:ring-primary-500 rounded {{ $borderClass }}" />
            @if ($label)
                <label for="{{ $inputId }}" class="ml-2 text-sm text-gray-700">
                    {{ $label }}
                </label>
            @endif
        </div>
    @endif

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
