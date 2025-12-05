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

<div class="flex flex-col gap-1.5 w-full {{ $class }}" x-data="summernoteField('{{ $textareaId }}', @entangle($model).live)" x-init="init()" wire:ignore>
    @if ($label)
        <label for="{{ $textareaId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <textarea id="{{ $textareaId }}-textarea" style="display:none;" name="{{ $name }}"
        placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>

    <div id="{{ $textareaId }}" class="border {{ $borderClass }}"></div>

    @if ($error)
        <p class="text-xs text-red-500 mt-1">{{ $error }}</p>
    @endif
</div>

@once
    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
        <style>
            .copyright-container {
                position: relative;
                display: inline-block;
            }

            .copyright-link {
                position: absolute;
                bottom: 5px;
                left: 5px;
                background-color: rgba(0, 0, 0, 0.7);
                color: white;
                padding: 2px 5px;
                font-size: 12px;
                border-radius: 3px;
                text-decoration: none;
                z-index: 10;
            }

            .copyright-link:hover {
                background-color: rgba(0, 0, 0, 0.9);
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

        <script>
            // Global state management
            window.summernoteInstances = window.summernoteInstances || {};
            window.summernoteMediaPickerInitialized = false;

            // Alpine.js component for individual Summernote fields
            document.addEventListener('alpine:init', () => {
                Alpine.data('summernoteField', (id, wireModel) => ({
                    id: id,
                    wireModel: wireModel,
                    isInitialized: false,
                    isUpdating: false,

                    init() {
                        this.$nextTick(() => {
                            this.initializeSummernote();
                        });
                    },

                    initializeSummernote() {
                        const el = document.getElementById(this.id);
                        const textarea = document.getElementById(this.id + '-textarea');

                        if (!el || !textarea || this.isInitialized) return;

                        const self = this;

                        $(el).summernote({
                            placeholder: textarea.getAttribute('placeholder') ||
                                'Enter your text...',
                            height: 250,
                            toolbar: [
                                ['style', ['style']],
                                ['font', ['fontname', 'fontsize', 'bold', 'underline',
                                    'clear'
                                ]],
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
                                'Roboto', 'Open Sans', 'Poppins', 'Montserrat', 'Lato',
                                'Nunito', 'Inter'
                            ],
                            fontNamesIgnoreCheck: ['Roboto', 'Open Sans', 'Poppins', 'Montserrat',
                                'Lato', 'Nunito', 'Inter'
                            ],
                            buttons: {
                                mediapicker: function(context) {
                                    const ui = $.summernote.ui;
                                    return ui.button({
                                        contents: '<i class="note-icon-picture"></i>',
                                        tooltip: 'Select Image from Media Library',
                                        click: function() {
                                            self.openMediaPicker(context);
                                        }
                                    }).render();
                                }
                            },
                            callbacks: {
                                onInit: function() {
                                    const initialContent = self.wireModel || textarea.value ||
                                        '';
                                    $(el).summernote('code', initialContent);
                                },
                                onChange: function(contents) {
                                    if (!self.isUpdating) {
                                        self.isUpdating = true;
                                        self.wireModel = contents;
                                        self.$nextTick(() => {
                                            self.isUpdating = false;
                                        });
                                    }
                                }
                            }
                        });

                        this.isInitialized = true;

                        // Watch for Livewire updates
                        this.$watch('wireModel', (value) => {
                            if (!this.isUpdating) {
                                const currentContent = $(el).summernote('code');
                                if (currentContent !== value) {
                                    this.isUpdating = true;
                                    $(el).summernote('code', value || '');
                                    this.$nextTick(() => {
                                        self.isUpdating = false;
                                    });
                                }
                            }
                        });

                        // Store instance reference
                        window.summernoteInstances[this.id] = {
                            element: el,
                            textarea: textarea,
                            component: this
                        };
                    },

                    openMediaPicker(context) {
                        if (!window.summernoteMediaPickerInitialized) {
                            this.createMediaPickerModal();
                        }

                        window.summernoteContext = context;

                        const modal = document.getElementById('summernote-media-picker-modal');
                        if (modal) {
                            modal.style.display = 'flex';
                            const alpineComponent = Alpine.$data(modal);
                            if (alpineComponent && alpineComponent.open) {
                                alpineComponent.open();
                            }
                        }
                    },

                    createMediaPickerModal() {
                        if (window.summernoteMediaPickerInitialized) return;

                        const modal = document.createElement('div');
                        modal.id = 'summernote-media-picker-modal';
                        modal.setAttribute('x-data',
                            `summernotePicker('{{ route('image.all') }}', '{{ $upload_url }}', '{{ $storage_url }}')`
                        );
                        modal.className = 'fixed inset-0 z-50 flex items-center justify-center';
                        modal.style.display = 'none';

                        modal.innerHTML = `
                            <div class="absolute inset-0 bg-black/25 backdrop-blur-md" @click="close()"></div>
                            <dialog open class="relative w-[90%] md:w-3/4 lg:w-1/2 h-[90%] md:h-3/4 flex flex-col bg-white rounded-lg shadow-xl" x-transition.scale.duration.300ms>
                                <header class="sticky top-0 flex items-center justify-between px-5 md:px-8 py-3.5 md:py-5 border-b">
                                    <h2 class="text-xl font-semibold">Media Picker</h2>
                                    <button @click="close()" class="w-8 h-8 flex items-center justify-center border rounded-full hover:bg-gray-100">✕</button>
                                </header>

                                <div class="border-b">
                                    <div class="flex gap-0">
                                        <button type="button" @click="tab = 'library'" :class="tab === 'library' ? 'bg-blue-600 text-white' : 'bg-gray-100'" class="w-full py-2.5 md:py-3.5 uppercase font-medium text-sm transition-all duration-300">Media Library</button>
                                        <button type="button" @click="tab = 'upload'" :class="tab === 'upload' ? 'bg-blue-600 text-white' : 'bg-gray-100'" class="w-full py-2.5 md:py-3.5 uppercase font-medium text-sm transition-all duration-300">Upload New</button>
                                    </div>
                                </div>

                                <!-- Copyright Options -->
                                <div class="px-5 md:px-8 py-3 bg-gray-50 border-b-0.25">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium mb-1">Copyright Text</label>
                                            <input type="text" x-model="copyrightText" class="bg-transparent w-full px-3 py-2 text-sm border-0.25 outline-none focus:ring-0" placeholder="© 2023 Your Company">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium mb-1">Copyright Link</label>
                                            <input type="text" x-model="copyrightLink" class="bg-transparent w-full px-3 py-2 text-sm border-0.25 outline-none focus:ring-0" placeholder="https://yourwebsite.com">
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-1 overflow-y-auto relative">
                                    <!-- Loading -->
                                    <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white/80 z-10">
                                        <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>

                                    <!-- Library Tab -->
                                    <div x-show="tab === 'library' && !loading" class="px-5 md:px-8 py-3.5 md:py-5">
                                        <div x-show="images.length > 0">
                                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
                                                <template x-for="image in images" :key="image.path">
                                                    <div @click="selectImage(image.path)" class="relative cursor-pointer border rounded overflow-hidden transition duration-300 hover:shadow-lg" :class="selected === image.path ? 'ring-2 ring-blue-600' : ''">
                                                        <img :src="storage_url + image.path" alt="Image" class="w-full h-36 object-cover">
                                                        <div x-show="selected === image.path" class="absolute inset-0 flex items-center justify-center bg-blue-600/25">
                                                            <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                        <div x-show="images.length === 0" class="text-center py-12">
                                            <h3 class="text-lg font-medium">No images</h3>
                                            <p class="mt-1.5 text-gray-600">Get started by uploading a new image.</p>
                                        </div>
                                    </div>

                                    <!-- Upload Tab -->
                                    <div x-show="tab === 'upload' && !loading" class="px-5 md:px-8 py-3.5 md:py-5">
                                        <div class="p-8 md:p-12 text-center border-2 border-dashed rounded-lg">
                                            <label for="summernote-file-upload" class="cursor-pointer">
                                                <span class="block text-sm font-medium text-blue-600 hover:text-blue-800">Choose a file</span>
                                                <input id="summernote-file-upload" type="file" @change="uploadFile($event)" accept="image/*" class="sr-only">
                                            </label>
                                            <p class="mt-1.5 text-sm text-gray-600">PNG, JPG, GIF up to 3MB</p>
                                            <div x-show="error" class="mt-2.5">
                                                <p class="text-xs text-red-600" x-text="error"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </dialog>
                        `;

                        document.body.appendChild(modal);
                        window.summernoteMediaPickerInitialized = true;
                    }
                }));
            });

            // Media picker Alpine component
            function summernotePicker(all_images, upload_url, storage_url) {
                return {
                    tab: 'library',
                    selected: null,
                    images: [],
                    loading: false,
                    error: null,
                    storage_url: storage_url,
                    copyrightText: '',
                    copyrightLink: '',

                    init() {
                        this.loadImages();
                    },

                    open() {
                        this.loadImages(true);
                    },

                    close() {
                        const modal = document.getElementById('summernote-media-picker-modal');
                        if (modal) {
                            modal.style.display = 'none';
                        }
                        this.selected = null;
                        this.error = null;
                    },

                    async loadImages(force = false) {
                        if (!force && this.images.length) return;

                        this.loading = true;
                        this.error = null;

                        try {
                            const response = await fetch(all_images);
                            const data = await response.json();
                            if (data.success) {
                                this.images = data.images;
                            }
                        } catch (err) {
                            console.error('Failed to load images:', err);
                            this.error = 'Failed to load images';
                        } finally {
                            this.loading = false;
                        }
                    },

                    async uploadFile(event) {
                        const file = event.target.files[0];
                        if (!file) return;

                        if (file.size > 3 * 1024 * 1024) {
                            this.error = 'File size must be less than 3MB';
                            return;
                        }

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
                                if (window.summernoteContext) {
                                    this.insertImage(this.storage_url + data.path);
                                }
                                await this.loadImages(true);
                                this.close();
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
                        if (window.summernoteContext) {
                            this.insertImage(this.storage_url + path);
                            this.close();
                        }
                    },
                    insertImage(imageSrc) {
                        if (this.copyrightText.trim()) {
                            const copyrightHtml = this.copyrightLink ?
                                `<a href="${this.copyrightLink}" target="_blank" class="copyright-link">${this.copyrightText}</a>` :
                                `<span class="copyright-link">${this.copyrightText}</span>`;
                            const image_html = `
                                    <div class="copyright-container">
                                        <img src="${imageSrc}" style="max-width: 100%;">
                                        ${copyrightHtml}
                                    </div>
                                `;

                            window.summernoteContext.invoke('editor.pasteHTML', image_html);
                        } else {
                            window.summernoteContext.invoke('editor.insertImage', imageSrc);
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
    }

    /* Copyright container */
    .note-editor .copyright-container {
        position: relative;
        display: inline-block;
    }

    /* Base copyright link styles (positioned at bottom right) */
    .note-editor .copyright-link {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 2px 5px;
        font-size: 12px;
        border-radius: 3px;
        text-decoration: none;
        z-index: 10;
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
