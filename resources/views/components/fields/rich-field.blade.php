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
        <label for="{{ $textareaId }}" class="font-medium tracking-wide text-base lg:text-lg">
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
                            ['para', ['paragraph', 'ul', 'ol']],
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
    .note-editor .note-editable {
        /* Use the same styles as .prose */
        font-family: Georgia, serif;
        /* fallback, replace with your font if needed */
        line-height: 1.6;
        padding: 1rem;
        min-height: 200px;
        outline: none;
        overflow-y: auto;
    }

    /* Headings inside summernote content */
    .note-editor .note-editable h1 {
        font-size: 2rem;
        font-family: "Open Sans", serif;
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .note-editor .note-editable h2 {
        font-size: 1.75rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 1.25rem;
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .note-editor .note-editable h3 {
        font-size: 1.5rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 1rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .note-editor .note-editable h4 {
        font-size: 1.25rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 0.75rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .note-editor .note-editable h5 {
        font-size: 1.125rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 0.5rem;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    .note-editor .note-editable h6 {
        font-size: 1rem;
        font-family: "Open Sans", serif;
        font-weight: 600;
        margin-top: 0.5rem;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }


    /* Links */
    .note-editor .note-editable a {
        text-decoration: underline;
        font-weight: 500;
        transition: color 0.2s;
    }

    /* Lists */
    .note-editor .note-editable ul,
    .note-editor .note-editable ol {
        padding-left: 1.25rem;
        margin-top: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .note-editor .note-editable ul {
        list-style-type: disc;
    }

    .note-editor .note-editable ol {
        list-style-type: decimal;
    }

    .note-editor .note-editable ul li,
    .note-editor .note-editable ol li {
        margin-bottom: 0.25rem;
        padding-left: 0.25rem;
    }

    /* Tables */
    .note-editor .note-editable table {
        width: 100%;
        table-layout: fixed;
        /* ensures equal column distribution */
        margin: 1rem 0;
        border-collapse: collapse;
    }

    .note-editor .note-editable tr {
        border-bottom: 1px solid hsl(240 5.9% 90%);
    }

    .note-editor .note-editable th {
        background-color: hsl(240 5.9% 90%);
        text-align: left;
        font-weight: 600;
    }

    .note-editor .note-editable td,
    .note-editor .note-editable th {
        padding: 0.75rem;
        vertical-align: top;

        /* wrapping rules */
        word-wrap: break-word;
        /* legacy */
        overflow-wrap: break-word;
        /* modern */
        white-space: normal !important;
    }

    /* Images */
    .note-editor .note-editable img {
        max-width: 100%;
        height: auto;
        margin: 1rem 0;
        border-radius: 0.375rem;
    }

    /* Blockquotes */
    .note-editor .note-editable blockquote {
        border-left: 2.5px solid hsl(240 5.9% 90%);
        padding-left: 1rem;
        font-style: italic;
        margin: 1rem 0;
    }

    /* Responsive font sizes */
    @media (min-width: 640px) {
        .note-editor .note-editable h1 {
            font-size: 2.5rem;
        }

        .note-editor .note-editable h2 {
            font-size: 2rem;
        }

        .note-editor .note-editable h3 {
            font-size: 1.75rem;
        }

        .note-editor .note-editable h5 {
            font-size: 1.25rem;
        }

        .note-editor .note-editable h6 {
            font-size: 1.125rem;
        }
    }

    @media (min-width: 768px) {
        .note-editor .note-editable h1 {
            font-size: 3rem;
        }

        .note-editor .note-editable h2 {
            font-size: 2.25rem;
        }

        .note-editor .note-editable h3 {
            font-size: 2rem;
        }

        .note-editor .note-editable h4 {
            font-size: 1.5rem;
        }

        .note-editor .note-editable h5 {
            font-size: 1.375rem;
        }

        .note-editor .note-editable h6 {
            font-size: 1.25rem;
        }


        .note-editor .note-editable table {
            display: table;
        }
    }
</style>
