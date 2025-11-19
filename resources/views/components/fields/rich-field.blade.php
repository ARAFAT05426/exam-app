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
        style="display:none;">{{ old($name, $value) }}</textarea>

    <div id="{{ $editorId }}" class="border {{ $borderClass }}" style="min-height: 400px;"></div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>

@once
    @push('styles')
        <link href="https://unpkg.com/grapesjs/dist/css/grapes.min.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/grapesjs"></script>

        <script>
            window.gjsInstances = window.gjsInstances || {};

            function initGrapesJS(id, model) {
                const container = document.getElementById(id);
                const textarea = document.getElementById(id + '-textarea');

                if (!container || !textarea) return;

                // Do not re-initialize
                if (window.gjsInstances[id]) return;

                const editor = grapesjs.init({
                    container: `#${id}`,
                    height: '400px',
                    fromElement: false,
                    storageManager: false,
                    canvas: {
                        styles: [],
                        scripts: []
                    },
                });

                // Set initial content
                editor.setComponents(textarea.value || "");

                // Sync to Livewire
                editor.on('change', function() {
                    const html = editor.getHtml() + editor.getCss();
                    textarea.value = html;

                    textarea.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                    textarea.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                });

                // Save instance
                window.gjsInstances[id] = editor;

                // Livewire listener
                if (typeof Livewire !== 'undefined') {
                    Livewire.on('gjs-update-' + id, (content) => {
                        if (editor.getHtml() !== content) {
                            editor.setComponents(content);
                        }
                    });
                }
            }

            function initAllGrapes() {
                document.querySelectorAll('[id^="gjs-"]').forEach(function(el) {
                    if (el.tagName === 'DIV' && !el.id.endsWith('-textarea')) {
                        const textarea = document.getElementById(el.id + '-textarea');
                        if (textarea) {
                            const model = textarea.getAttribute('wire:model');
                            initGrapesJS(el.id, model);
                        }
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', initAllGrapes);
            document.addEventListener('livewire:load', initAllGrapes);
            document.addEventListener('livewire:initialized', initAllGrapes);

            if (typeof Livewire !== 'undefined') {
                Livewire.hook('message.processed', () => setTimeout(initAllGrapes, 100));
            }
        </script>
    @endpush
@endonce

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                initGrapesJS('{{ $editorId }}', '{{ $model }}');
            }, 100);
        });
    </script>
@endpush


<style>
    .note-editor .note-editable {
        font-family: Georgia, serif;
        line-height: 1.6;
        padding: 1rem;
        min-height: 200px;
        outline: none;
        overflow-y: auto;
    }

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

    .note-editor .note-editable a {
        text-decoration: underline;
        font-weight: 500;
        transition: color 0.2s;
    }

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

    .note-editor .note-editable table {
        width: 100%;
        margin: 1rem 0;
        border-collapse: collapse;
        overflow-x: auto;
        display: block;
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
    }

    .note-editor .note-editable img {
        max-width: 100%;
        height: auto;
        margin: 1rem 0;
        border-radius: 0.375rem;
    }

    .note-editor .note-editable blockquote {
        border-left: 2.5px solid hsl(240 5.9% 90%);
        padding-left: 1rem;
        font-style: italic;
        margin: 1rem 0;
    }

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
