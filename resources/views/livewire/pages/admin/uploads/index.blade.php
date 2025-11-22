<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    public array $images = [];
    public string $selected = '';
    public array $available = [];

    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
    private const DISK = 'public';

    public function mount(): void
    {
        $this->loadFolders();
        $this->loadImages();
    }

    public function loadFolders(): void
    {
        try {
            $dirs = Storage::disk(self::DISK)->allDirectories();

            $excluded = ['.thumbnails', 'cache', 'temp'];
            $filtered = array_filter($dirs, fn($dir) => !collect($excluded)->contains(fn($ex) => str_contains(strtolower($dir), strtolower($ex))));

            // Format folders for select field component
            $this->available = collect($filtered)
                ->map(
                    fn($folder) => [
                        'value' => $folder,
                        'label' => $folder,
                    ],
                )
                ->values()
                ->toArray();
        } catch (\Exception $e) {
            $this->addError('folders', 'Failed to load folders: ' . $e->getMessage());
            $this->available = [];
        }
    }

    public function loadImages(): void
    {
        try {
            $files = Storage::disk(self::DISK)->allFiles($this->selected ?: '');

            $images = array_filter($files, fn($file) => in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::ALLOWED_EXTENSIONS));

            $this->images = collect($images)
                ->map(
                    fn($file) => [
                        'path' => $file,
                        'url' => Storage::disk(self::DISK)->url($file),
                        'name' => basename($file),
                        'folder' => dirname($file) !== '.' ? dirname($file) : 'Root',
                        'size' => $this->formatBytes(Storage::disk(self::DISK)->size($file)),
                    ],
                )
                ->sortBy('name')
                ->values()
                ->toArray();
        } catch (\Exception $e) {
            $this->addError('images', 'Failed to load images: ' . $e->getMessage());
            $this->images = [];
        }
    }

    public function updatedSelected(): void
    {
        $this->loadImages();
    }

    public function delete(string $path): void
    {
        try {
            if (!Storage::disk(self::DISK)->exists($path)) {
                $this->addError('delete', 'Image not found.');
                return;
            }

            Storage::disk(self::DISK)->delete($path);
            $this->loadImages();

            session()->flash('success', 'Image deleted successfully.');
        } catch (\Exception $e) {
            $this->addError('delete', 'Failed to delete image: ' . $e->getMessage());
        }
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1_048_576) {
            return round($bytes / 1_048_576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }
};
?>

<div>
    {{-- Flash Messages --}}
    @foreach (['success', 'error', 'info', 'warning'] as $msg)
        @if (session()->has($msg))
            <x-common.flash-message :type="$msg" :message="session($msg)" />
        @endif
    @endforeach

    {{-- Folder Filter --}}
    <div class="mb-5">
        <x-fields.select-field name="selected" model="selected" label="Filter by Folder" :options="$available"
            placeholder="All Folders" :live="true" />

        <p class="mt-2.5 text-center text-sm text-muted-foreground">
            {{ count($images) }} {{ Str::plural('image', count($images)) }} found
            @if ($selected)
                in "<span class="font-medium text-foreground">{{ $selected }}</span>"
            @endif
        </p>
    </div>

    {{-- Loading Skeleton --}}
    <div wire:loading class="w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
            @foreach (range(1, 8) as $i)
                <div wire:key="skeleton-{{ $i }}"
                    class="p-3.5 bg-light space-y-2.5 border rounded-xs animate-pulse overflow-hidden">
                    <div class="aspect-[4/3] bg-gray-300 rounded-sm"></div>
                    <div class="h-6 bg-gray-300 rounded-xs w-3/4"></div>
                    <div class="flex justify-between gap-2">
                        <div class="h-4 bg-gray-300 rounded-xs w-1/3"></div>
                        <div class="h-4 bg-gray-300 rounded-xs w-1/6"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Image Grid --}}
    <div wire:loading.remove>
        @if (count($images))
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
                @foreach ($images as $idx => $img)
                    <article wire:key="image-{{ $idx }}"
                        class="group p-3.5 bg-light space-y-2.5 border rounded-xs overflow-hidden hover:shadow-md transition-shadow duration-300">
                        {{-- Image Preview --}}
                        <div class="aspect-[4/3] border-b overflow-hidden bg-gray-100">
                            <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 cursor-pointer"
                                loading="lazy" onclick="window.open('{{ $img['url'] }}', '_blank')">
                        </div>

                        {{-- Image Title & Actions --}}
                        <div class="flex items-center justify-between gap-2 min-w-0">
                            <h3 class="text-sm font-medium truncate" title="{{ $img['name'] }}">
                                {{ $img['name'] }}
                            </h3>
                            <div class="flex items-center gap-1 flex-shrink-0">
                                <button type="button" onclick="window.open('{{ $img['url'] }}', '_blank')"
                                    title="View full size"
                                    class="p-1 text-blue-500 hover:text-blue-700 hover:bg-blue-50 rounded transition-all duration-150"
                                    aria-label="View {{ $img['name'] }}">
                                    <x-icons.eye class="size-5" />
                                </button>
                                <button type="button" wire:click="delete('{{ $img['path'] }}')" title="Delete image"
                                    onclick="return confirm('Are you sure you want to delete \'{{ addslashes($img['name']) }}\'? This action cannot be undone.')"
                                    class="p-1 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-xs transition-all duration-150"
                                    aria-label="Delete {{ $img['name'] }}">
                                    <x-icons.trash class="size-4" />
                                </button>
                            </div>
                        </div>

                        {{-- Image Metadata --}}
                        <div class="flex items-center justify-between text-xs text-muted-foreground">
                            <p class="truncate flex-1" title="{{ $img['folder'] }}">
                                📁 {{ $img['folder'] }}
                            </p>
                            <p class="font-medium flex-shrink-0">{{ $img['size'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>

                <h3 class="text-lg font-semibold text-gray-900 mb-2">
                    No images found
                </h3>

                <p class="des mb-4">
                    @if ($selected)
                        No images found in the "{{ $selected }}" folder.
                    @else
                        No images found in any folders.
                    @endif
                </p>

                @if ($selected)
                    <button type="button" wire:click="$set('selected', '')"
                        class="px-5 py-2 text-sm font-medium text-blue-700 bg-blue-100 rounded-xs hover:bg-blue-200 transition-colors duration-150">
                        View all folders
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
