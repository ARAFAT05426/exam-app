{{-- resources/views/components/fields/summernote-editor.blade.php --}}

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
    'upload_url' => route('image.upload'),
])

@php
    $textareaId = 'summernote-' . ($name ? str_replace(['[', ']'], '_', $name) : 'textarea') . '-' . uniqid();
    $borderClass = $error ? 'border-red-500' : 'border-gray-300';
    $storage_url = \Illuminate\Support\Facades\Storage::url('');
@endphp

<div class="flex flex-col gap-1.5 w-full {{ $class }}" wire:ignore>
    @if ($label)
        <label for="{{ $textareaId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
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
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <script>
            window.summernoteInstances = window.summernoteInstances || {};

            function initSummernote(id, model) {
                const el = document.getElementById(id);
                const textarea = document.getElementById(id + '-textarea');

                if (!el || el.hasAttribute('data-initialized')) return;

                $(el).summernote({
                    placeholder: textarea.getAttribute('placeholder') || 'Enter your text...',
                    height: 250,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['fontname', 'fontsize', 'bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['paragraph', 'ul', 'ol']],
                        ['table', ['table']],
                        ['insert', ['link', 'mediapicker']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    fontNames: [
                        'Arial', 'Verdana', 'Tahoma', 'Trebuchet MS',
                        'Times New Roman', 'Georgia', 'Garamond',
                        'Courier New', 'Lucida Console',
                        'Roboto', 'Open Sans', 'Poppins', 'Montserrat', 'Lato', 'Nunito', 'Inter'
                    ],
                    fontNamesIgnoreCheck: ['Roboto', 'Open Sans', 'Poppins', 'Montserrat', 'Lato', 'Nunito', 'Inter'],
                    buttons: {
                        mediapicker: function(context) {
                            const ui = $.summernote.ui;

                            // Create button
                            const button = ui.button({
                                contents: '<i class="note-icon-picture"></i>',
                                tooltip: 'Select Image from Media Library',
                                click: function() {
                                    // Store the context for later use
                                    window.summernoteContext = context;

                                    // Open media picker modal
                                    const mediaPickerModal = document.getElementById(
                                        'summernote-media-picker-modal');
                                    if (mediaPickerModal) {
                                        mediaPickerModal.style.display = 'flex';
                                    } else {
                                        // Create modal if it doesn't exist
                                        createMediaPickerModal();
                                    }
                                }
                            });

                            return button.render();
                        }
                    },
                    callbacks: {
                        onInit: function() {
                            $(el).summernote('code', textarea.value || '');
                        },
                        onChange: function(contents) {
                            textarea.value = contents;
                            textarea.dispatchEvent(new Event('input', {
                                bubbles: true
                            }));
                        }
                    }
                });

                el.setAttribute('data-initialized', 'true');
                window.summernoteInstances[id] = {
                    element: el,
                    textarea: textarea,
                    model: model
                };
            }

            function createMediaPickerModal() {
                const modal = document.createElement('div');
                modal.id = 'summernote-media-picker-modal';
                modal.setAttribute('x-data',
                    `summernotePicker('{{ route('image.all') }}', '{{ $upload_url }}', '{{ $storage_url }}')`);
                modal.className = 'fixed inset-0 z-50 flex-center';
                modal.style.display = 'none';

                modal.innerHTML = `
                    <div class="absolute inset-0 bg-black/25 backdrop-blur-md" aria-hidden="true" @click="close()"></div>

                    <dialog open aria-labelledby="media-picker-title"
                        class="relative size-[90%] md:w-3/4 lg:w-1/2 md:h-3/4 flex flex-col bg-bg-primary rounded-sm shadow"
                        x-transition.scale.duration.300ms>

                        <header class="sticky top-0 flex-between px-5 md:px-8 py-3.5 md:py-5 border-b-0.25 rounded-sm z-1">
                            <h2 id="media-picker-title" class="h7">Media Picker</h2>
                            <button @click="close()" aria-label="Close media picker"
                                class="w-8 h-8 flex-center border-0.25 rounded-full">✕</button>
                        </header>

                        <div class="border-b-0.25">
                            <div class="flex gap-3.5">
                                <button type="button" @click="tab = 'library'"
                                    :class="tab === 'library' ? 'bg-primary text-white' : ''"
                                    class="w-full py-2.5 md:py-3.5 uppercase font-medium text-sm transition-all duration-300">
                                    Media Library
                                </button>
                                <button type="button" @click="tab = 'upload'"
                                    :class="tab === 'upload' ? 'bg-primary text-white' : ''"
                                    class="w-full py-2.5 md:py-3.5 uppercase font-medium text-sm transition-all duration-300">
                                    Upload New
                                </button>
                            </div>
                        </div>

                        <div class="flex-1 overflow-y-auto relative">

                            <!-- Loader Overlay -->
                            <div x-show="loading" class="absolute inset-0 flex-center z-5">
                                <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>

                            <!-- Library Tab -->
                            <div x-show="tab === 'library' && !loading" class="px-5 md:px-8 py-3.5 md:py-5 relative z-0">
                                <div x-show="images.length > 0">
                                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
                                        <template x-for="image in images" :key="image.path">
                                            <div @click="selectImage(image.path)"
                                                class="group relative cursor-pointer border-0.25 rounded-sm overflow-hidden transition duration-300"
                                                :class="selected === image.path ? 'border-2.5 border-primary' : ''">
                                                <img :src="storage_url + image.path" alt="Image"
                                                    class="w-full h-36 object-cover">
                                                <div x-show="selected === image.path"
                                                    class="absolute inset-0 flex-center bg-primary/25">
                                                    <svg class="size-5 md:size-8 text-primary" fill="currentColor"
                                                        viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <div x-show="images.length === 0" class="text-center py-12">
                                    <h3 class="mt-2.5 h7 font-medium">No images</h3>
                                    <p class="mt-1.5">Get started by uploading a new image.</p>
                                </div>
                            </div>

                            <!-- Upload Tab -->
                            <div x-show="tab === 'upload' && !loading" class="px-5 md:px-8 py-3.5 md:py-5 relative z-0">
                                <div class="p-8 md:p-12 h-48 text-center border-2.5 border-dashed rounded-xs">
                                    <label for="summernote-file-upload" class="cursor-pointer">
                                        <span class="mt-1.5 block text-sm font-medium text-primary hover:text-primary/80">
                                            Choose a file
                                        </span>
                                        <input id="summernote-file-upload" type="file" @change="uploadFile($event)"
                                            accept="image/*" class="sr-only">
                                    </label>
                                    <p class="mt-1.5">PNG, JPG, GIF up to 3072KB</p>

                                    <div x-show="error" class="mt-2.5">
                                        <p class="text-xs text-red-600" x-text="error"></p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </dialog>
                `;

                document.body.appendChild(modal);

                // Initialize Alpine.js on the new element
                if (window.Alpine) {
                    window.Alpine.initTree(modal);
                }
            }

            function initAllSummernotes() {
                document.querySelectorAll('[id^="summernote-"]:not([data-initialized])').forEach(function(el) {
                    const textarea = document.getElementById(el.id + '-textarea');
                    if (textarea) {
                        const model = textarea.getAttribute('wire:model');
                        initSummernote(el.id, model);
                    }
                });
            }

            // Livewire sync
            if (typeof Livewire !== 'undefined') {
                Livewire.hook('message.processed', (message, component) => {
                    Object.keys(window.summernoteInstances).forEach(id => {
                        const instance = window.summernoteInstances[id];
                        const serverValue = component.serverMemo.data[instance.model];
                        if (serverValue !== undefined && $(instance.element).summernote('code') !==
                            serverValue) {
                            $(instance.element).summernote('code', serverValue);
                        }
                    });
                });
            }

            document.addEventListener('DOMContentLoaded', initAllSummernotes);
            document.addEventListener('livewire:load', initAllSummernotes);
        </script>

        <script>
            function summernotePicker(all_images, upload_url, storage_url) {
                return {
                    modal: true,
                    tab: 'library',
                    selected: null,
                    images: [],
                    loading: false,
                    error: null,
                    storage_url: storage_url,

                    init() {
                        this.loadImages(true);
                    },

                    open() {
                        this.modal = true;
                        // force load every time modal opens
                        this.loadImages(true);
                    },

                    close() {
                        this.modal = false;
                        const modal = document.getElementById('summernote-media-picker-modal');
                        if (modal) {
                            modal.style.display = 'none';
                        }
                    },

                    async loadImages(force = false) {
                        if (!force && this.images.length) return; // skip if already loaded
                        this.loading = true;
                        try {
                            const response = await fetch(all_images);
                            const data = await response.json();
                            if (data.success) this.images = data.images;
                        } catch (err) {
                            console.error('Failed to load images:', err);
                        } finally {
                            this.loading = false;
                        }
                    },

                    async uploadFile(event) {
                        const file = event.target.files[0];
                        if (!file) return;

                        this.loading = true;
                        this.error = null;

                        const formData = new FormData();
                        formData.append('image', file);

                        try {
                            const response = await fetch(upload_url, {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                }
                            });
                            const data = await response.json();
                            if (data.success) {
                                this.selected = data.path;
                                // Insert the uploaded image into the editor
                                if (window.summernoteContext) {
                                    window.summernoteContext.invoke('editor.insertImage', this.storage_url + data.path);
                                    this.close();
                                }
                                await this.loadImages(true); // refresh library after upload
                            } else {
                                this.error = data.message || 'Upload failed';
                            }
                        } catch (err) {
                            this.error = 'Upload failed: ' + err.message;
                        } finally {
                            this.loading = false;
                            event.target.value = '';
                        }
                    },

                    selectImage(path) {
                        this.selected = path;
                        // Insert the selected image into the editor
                        if (window.summernoteContext) {
                            window.summernoteContext.invoke('editor.insertImage', this.storage_url + path);
                            this.close();
                        }
                    }
                }
            }
        </script>
    @endpush
@endonce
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
