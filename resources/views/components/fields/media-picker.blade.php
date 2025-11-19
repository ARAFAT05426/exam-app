{{-- resources/views/components/fields/media-picker.blade.php --}}

@props([
    'id' => '',
    'name' => '',
    'label' => '',
    'model' => null,
    'error' => '',
    'required' => false,
    'class' => '',
    'accept' => 'image/*',
    'maxSize' => 3072,
    'upload_url' => route('image.upload'),
    'all_images' => route('image.all'),
])

@php
    use Illuminate\Support\Facades\Storage;

    $inputId = $id ?: ($name ?: 'media-' . uniqid());
    $bind = $model ? "wire:model.defer={$model}" : '';
    $borderClass = $error ? 'border-red-500' : 'border-[hsl(240_5.9%_90%)]';
    $storage_url = Storage::url('');
@endphp

<div x-data="picker('{{ $all_images }}', '{{ $upload_url }}', '{{ $storage_url }}', @entangle($model).live)" class="flex flex-col gap-1.5 w-full {{ $class }}">

    @if ($label)
        <label for="{{ $inputId }}" class="font-medium tracking-wide text-base lg:text-lg">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    {{-- Hidden Input with wire:model binding --}}
    <input type="hidden" id="{{ $inputId }}" name="{{ $name }}" {!! $bind !!} />

    {{-- Trigger Button --}}
    <button type="button" @click="open()"
        class="relative w-full flex items-center text-left border-0.25 rounded-xs {{ $borderClass }}
               outline-none focus:border-primary
               transition-all duration-300">
        <span class="px-5 pt-3.5 pb-3 bg-primary text-white">
            Choose File
        </span>
        <span class="px-3.5 py-3 text-xs md:text-sm opacity-75"
            x-text="selected ? 'Change Image' : 'Select or Upload Image'"></span>
    </button>

    {{-- Preview Selected Image --}}
    <template x-if="selected">
        <div class="mt-1.5 relative inline-block">
            <img :src="storage_url + selected" alt="Selected"
                class="h-28 md:h-36 w-auto object-cover border-0.25 rounded-xs">
        </div>
    </template>

    @if ($error)
        <p class="mt-1 text-xs text-red-500">{{ $error }}</p>
    @endif

    {{-- Modal --}}
    <div x-cloak x-show="modal" x-transition.opacity.duration.300ms @keydown.escape.window="close()"
        class="fixed inset-0 z-20 flex-center">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black/25 backdrop-blur-md" aria-hidden="true" x-transition.opacity
            @click="close()"></div>

        <!-- Modal Panel -->
        <dialog open aria-labelledby="media-picker-title"
            class="relative size-[90%] md:w-3/4 lg:w-1/2 md:h-3/4 flex flex-col bg-bg-primary rounded-sm shadow"
            x-transition.scale.duration.300ms>

            <!-- Header -->
            <header class="sticky top-0 flex-between px-5 md:px-8 py-3.5 md:py-5 border-b-0.25 rounded-sm z-1">
                <h2 id="media-picker-title" class="h7">Media Picker</h2>
                <button @click="close()" aria-label="Close media picker"
                    class="w-8 h-8 flex-center border-0.25 rounded-full">
                    ✕
                </button>
            </header>

            <!-- Tabs -->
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

            <!-- Content -->
            <div class="flex-1 overflow-y-auto">
                <!-- Loading State -->
                <div x-show="loading" class="px-5 md:px-8 py-3.5 md:py-5">
                    <div class="flex-center py-12">
                        <x-icons.spinner class="size-8 md:size-12 text-primary animate-spin" />
                    </div>
                </div>

                <!-- Library Tab -->
                <div x-show="tab === 'library' && !loading" class="px-5 md:px-8 py-3.5 md:py-5">
                    <div x-show="images.length > 0">
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
                            <template x-for="image in images" :key="image.path">
                                <div @click="selectImage(image.path)"
                                    class="group relative cursor-pointer overflow-hidden border-0.25 transition duration-300"
                                    :class="selected === image.path ? 'border-primary' : ''">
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
                        <svg class="mx-auto size-12 md:size-16 opacity-75" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>

                        <h3 class="mt-2.5 h7 font-medium">No images</h3>
                        <p class="mt-1.5 ">Get started by uploading a new image.</p>
                    </div>
                </div>

                <!-- Upload Tab -->
                <div x-show="tab === 'upload'" class="px-5 md:px-8 py-3.5 md:py-5">
                    <div class="">
                        <div class="p-8 md:p-12 text-center border-2.5 border-dashed rounded-xs">
                            <svg class="mx-auto size-12 md:size-16 opacity-75" stroke="currentColor" fill="none"
                                viewBox="0 0 48 48">
                                <path
                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <div class="mt-1.5">
                                <label for="file-upload-{{ $inputId }}" class="cursor-pointer">
                                    <span class="mt-1.5 block text-sm font-medium text-primary hover:text-primary/80">
                                        Choose a file
                                    </span>
                                    <input id="file-upload-{{ $inputId }}" type="file"
                                        @change="uploadFile($event)" accept="{{ $accept }}" class="sr-only"
                                        :disabled="uploading">
                                </label>
                                <p class="mt-1.5 ">
                                    PNG, JPG, GIF up to {{ $maxSize }}KB
                                </p>
                            </div>

                            <div x-show="uploading" class="mt-3.5 flex-center">
                                <x-icons.spinner class="size-8 md:size-12 text-primary animate-spin" />
                            </div>

                            <div x-show="error" class="mt-3.5">
                                <p class="text-xs text-red-600" x-text="error"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </dialog>
    </div>
</div>

<script>
    function picker(all_images, upload_url, storage_url, selected) {
        return {
            modal: false,
            tab: 'library',
            selected: selected,
            images: [],
            loading: false,
            uploading: false,
            error: null,
            storage_url: storage_url,

            open() {
                this.modal = true;
                this.loadImages();
            },

            close() {
                this.modal = false;
            },

            async loadImages() {
                this.loading = true;
                try {
                    const response = await fetch(all_images);
                    const data = await response.json();

                    if (data.success) {
                        this.images = data.images;
                    }
                } catch (error) {
                    console.error('Failed to load images:', error);
                } finally {
                    this.loading = false;
                }
            },

            selectImage(path) {
                this.selected = path;
                this.close();
            },

            async uploadFile(event) {
                const file = event.target.files[0];
                if (!file) return;

                this.uploading = true;
                this.error = null;

                const formData = new FormData();
                formData.append('image', file);

                try {
                    const response = await fetch(upload_url, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        }
                    });

                    const data = await response.json();

                    if (data.success) {
                        this.selected = data.path;
                        await this.loadImages();
                        this.close();
                    } else {
                        this.error = data.message || 'Upload failed';
                    }
                } catch (error) {
                    this.error = 'Upload failed: ' + error.message;
                } finally {
                    this.uploading = false;
                    event.target.value = '';
                }
            }
        }
    }
</script>
