@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'value' => '',
    'error' => '',
    'placeholder' => 'Enter your text...',
    'required' => false,
    'class' => '',
])

@php
    $textareaId = $id ?: ($name ? 'summernote-' . str_replace(['[', ']'], '_', $name) : 'summernote-' . uniqid());
    $borderClass = $error ? 'border-red-500' : 'border-gray-300';
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}" wire:ignore>
    @if ($label)
        <label for="{{ $textareaId }}" class="font-medium tracking-wide text-sm lg:text-base">
            {{ $label }} @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <textarea id="{{ $textareaId }}-textarea" style="display:none;" wire:model="{{ $model }}"
        name="{{ $name }}">{{ old($name, $value) }}</textarea>

    <div id="{{ $textareaId }}" class="border {{ $borderClass }}"></div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>

@once
    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
        <script>
            function initSummernote(id, model) {
                const el = document.getElementById(id);
                const textarea = document.getElementById(id + '-textarea');

                if (el && !el.hasAttribute('data-initialized')) {
                    $(el).summernote({
                        placeholder: '{{ $placeholder }}',
                        height: 200,
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['link']],
                            ['view', ['fullscreen', 'codeview', 'help']]
                        ],
                        callbacks: {
                            onInit: function() {
                                $(el).summernote('code', textarea.value || '');
                            },
                            onChange: function(contents) {
                                textarea.value = contents;
                                // For Livewire v2
                                textarea.dispatchEvent(new Event('input'));
                                // For Livewire v3
                                textarea.dispatchEvent(new Event('change'));
                            },
                            onBlur: function() {
                                $(el).summernote('saveRange');
                            }
                        }
                    });
                    el.setAttribute('data-initialized', 'true');

                    // Listen for Livewire model updates
                    Livewire.on('summernote-update-' + id, (content) => {
                        if ($(el).summernote('code') !== content) {
                            $(el).summernote('code', content);
                        }
                    });
                }
            }

            document.addEventListener('DOMContentLoaded', () => {
                initSummernote('{{ $textareaId }}', '{{ $model }}');
            });

            // Re-initialize after Livewire updates
            document.addEventListener('livewire:load', function() {
                initSummernote('{{ $textareaId }}', '{{ $model }}');
            });

            Livewire.hook('message.processed', (message, component) => {
                // Only reinitialize if this component was updated
                if (component.serverMemo.data['{{ $model }}'] !== undefined) {
                    initSummernote('{{ $textareaId }}', '{{ $model }}');
                }
            });
        </script>
    @endpush
@endonce

<style>
    .note-modal-footer {
        display: none;
    }
</style>
