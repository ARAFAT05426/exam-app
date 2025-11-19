@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '',
    'error' => '',
    'placeholder' => 'Start designing...',
    'required' => false,
    'class' => '',
])

@php
    $editorId = $id ?: ($name ? 'gjs-' . str_replace(['[', ']', '_'], '-', $name) : 'gjs-' . uniqid());
    $borderClass = $error ? 'border-red-500' : 'border-gray-300';
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}" wire:ignore>
    @if ($label)
        <label for="{{ $editorId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <textarea id="{{ $editorId }}-textarea" wire:model="{{ $model }}" name="{{ $name }}"
        style="display:none;">
        {{ old($name, $value) }}
    </textarea>

    <div id="{{ $editorId }}" class="border {{ $borderClass }}" style="min-height: 500px;"></div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/grapesjs-preset-webpage/dist/grapesjs-preset-webpage.min.css">
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => initGrapesJS('{{ $editorId }}'), 200);
        });

        document.addEventListener('livewire:load', function() {
            setTimeout(() => initGrapesJS('{{ $editorId }}'), 200);
        });
    </script>
@endpush
