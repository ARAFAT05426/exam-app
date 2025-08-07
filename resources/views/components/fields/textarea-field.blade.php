{{-- resources/views/components/fields/textarea-field.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '',
    'error' => '',
    'rows' => 4,
    'placeholder' => 'Enter your text...',
    'required' => false,
    'autofocus' => false,
    'class' => '',
])

@php
    $textareaId = $id ?: ($name ?: 'textarea-' . uniqid());
    $bind = $model ? "wire:model.defer={$model}" : '';
    $borderClass = $error ? 'border-red-500 text-red-500' : 'border-[hsl(240_5.9%_90%)]';
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}">
    @if ($label)
        <label for="{{ $textareaId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <textarea id="{{ $textareaId }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }} {{ $autofocus ? 'autofocus' : '' }} {!! $bind !!}
        class="w-full px-3.5 py-2.5 text-sm bg-transparent border rounded-xs outline-none resize-y focus:ring-0 focus:border-primary-500 {{ $borderClass }}">{{ old($name, $value) }}</textarea>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>
