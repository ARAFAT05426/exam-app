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

            $this->available = ['' => 'All Folders'] + array_combine($filtered, $filtered);
        } catch (\Exception $e) {
            $this->addError('folders', 'Failed to load folders: ' . $e->getMessage());
            $this->available = ['' => 'All Folders'];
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
                        'size' => $this->format(Storage::disk(self::DISK)->size($file)),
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

    private function format(int $bytes): string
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

    {{-- Folder Select Dropdown --}}
    <div class="mb-5 p-3.5 bg-light border rounded-xs relative w-full" x-data="{
        open: false,
        selectedLabel: '{{ $selected ?: '-- Select Folder --' }}',
        selectedValue: '{{ $selected }}',
        select(value, label) {
            this.selectedValue = value;
            this.selectedLabel = label;
            this.open = false;
            @this.set('selected', value);
        }
    }">
        <input type="hidden" x-model="selectedValue" name="selected" />

        <button type="button" class="flex-between w-full text-left text-sm border rounded-xs px-5 py-2.5"
            @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="listbox">
            <span class="capitalize" x-text="selectedLabel"></span>
            <svg :class="{ 'rotate-90': open }" class="size-3.5 transition-transform duration-200" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <div x-show="open" @click.away="open = false" x-transition
            class="absolute inset-x-0 top-full mt-1.5 w-full bg-light border rounded-xs max-h-60 overflow-y-auto text-xs"
            role="listbox" tabindex="-1">
            @foreach ($available as $value => $label)
                <div role="option" tabindex="0" @click="select('{{ $value }}', '{{ $label }}')"
                    @keydown.enter.prevent="select('{{ $value }}', '{{ $label }}')"
                    :class="selectedValue === '{{ $value }}' ? 'bg-primary text-white font-semibold' :
                        'hover:bg-primary/25 cursor-pointer'"
                    class="px-3.5 py-1.5 capitalize border-b-0.25 last:border-b-0">
                    {{ $label }}
                </div>
            @endforeach
        </div>

        <div class="mt-1.5 text-center des capitalize">
            {{ count($images) }} {{ Str::plural('image', count($images)) }} found
            <template x-if="selectedValue">
                <span> in "<span x-text="selectedLabel"></span>"</span>
            </template>
        </div>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading class="w-full text-center py-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5">
            @foreach (range(1, 8) as $i)
                <div wire:key="skeleton-{{ $i }}"
                    class="p-3.5 bg-white space-y-2.5 border rounded-xs animate-pulse overflow-hidden">
                    <div class="aspect-[4/3] bg-gray-300 rounded-sm"></div>
                    <div class="flex justify-between gap-3.5 min-w-0 h-6 bg-gray-300 rounded-xs w-3/4"></div>
                    <div class="flex justify-between des">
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
                    <div wire:key="image-{{ $idx }}"
                        class="p-3.5 bg-white space-y-2.5 border rounded-xs overflow-hidden">
                        <div class="aspect-[4/3] border-b overflow-hidden">
                            <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-200 cursor-pointer"
                                loading="lazy" onclick="window.open('{{ $img['url'] }}', '_blank')">
                        </div>
                        <div class="flex justify-between gap-3.5 min-w-0 items-center">
                            <h3 class="truncate" title="{{ $img['name'] }}">{{ $img['name'] }}</h3>
                            <div class="flex items-center gap-1">
                                <button onclick="window.open('{{ $img['url'] }}', '_blank')" title="View full size"
                                    class="text-blue-500 hover:text-blue-700 transition duration-150">
                                    <x-icons.eye class="size-5" />
                                </button>
                                <button wire:click="delete('{{ $img['path'] }}')" title="Delete image"
                                    onclick="return confirm('Are you sure you want to delete \'{{ addslashes($img['name']) }}\'? This action cannot be undone.')"
                                    class="text-red-500 hover:text-red-700 transition duration-150">
                                    <x-icons.trash class="size-4" />
                                </button>
                            </div>
                        </div>
                        <div class="flex justify-between des">
                            <p class="truncate" title="{{ $img['folder'] }}">📁 {{ $img['folder'] }}</p>
                            <p>{{ $img['size'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No images found</h3>
                <p class="mt-2 text-gray-500">
                    @if ($selected)
                        No images found in the "{{ $selected }}" folder.
                    @else
                        No images found in any folders.
                    @endif
                </p>
                @if ($selected)
                    <button wire:click="$set('selected', '')"
                        class="mt-4 px-4 py-2 text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 transition duration-150">
                        View all folders
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>
