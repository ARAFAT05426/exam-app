<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;

new class extends Component {

    public array $images = [];

    private const DISK = 'public';
    private const PATH = 'uploads';
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    public function mount(): void
    {
        $this->load();
    }

    public function load(): void
    {
        $disk = Storage::disk(self::DISK);

        $this->images = collect($disk->files(self::PATH))
            ->filter(fn ($file) =>
                in_array(
                    strtolower(pathinfo($file, PATHINFO_EXTENSION)),
                    self::ALLOWED_EXTENSIONS,
                    true
                )
            )
            ->map(fn ($file) => [
                'name' => basename($file),
                'size' => $this->format($disk->size($file)),
                'url'  => $disk->url($file),
            ])
            ->sortBy('name')
            ->values()
            ->toArray();
    }

    public function delete(string $name): void
    {
        $path = self::PATH . '/' . $name;

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
            $this->load();
            session()->flash('success', 'Image deleted.');
        }
    }

    private function format(int $bytes): string
    {
        return match (true) {
            $bytes >= 1048576 => round($bytes / 1048576, 2) . ' MB',
            $bytes >= 1024    => round($bytes / 1024, 2) . ' KB',
            default           => $bytes . ' B',
        };
    }
};?>
<div class="space-y-5">

    {{-- Flash --}}
    @if (session()->has('success'))
    <x-common.flash-message type="success" :message="session('success')" />
    @endif

    {{-- Images --}}
    @if (count($images))
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-2.5">

        @foreach ($images as $img)
        <article class="group p-5 bg-background space-y-3.5 transition-all overflow-hidden">

            <div class="aspect-4/3 overflow-hidden">
                <img src="{{ $img['url'] }}" alt="{{ $img['name'] }}"
                    class="w-full h-full object-cover group-hover:scale-[1.125] transition-all duration-500"
                    onclick="window.open('{{ $img['url'] }}', '_blank')">
            </div>

            <div class="space-y-1.5">
                <div class="flex-between gap-2.5">
                    <p class="line-clamp-1 font-medium truncate">
                        {{ $img['name'] }}
                    </p>

                    <button wire:click="delete('{{ $img['name'] }}')" onclick="return confirm('Delete this image?')"
                        class="text-red-600 hover:text-red-800">
                        <x-icons.trash class="size-5" />
                    </button>
                </div>

                <p class="font-bold text-xs uppercase opacity-75">
                    {{ $img['size'] }}
                </p>
            </div>
        </article>
        @endforeach

        <p class="col-span-full font-medium text-center">
            {{ count($images) }} {{ \Illuminate\Support\Str::plural('image', count($images)) }}
        </p>

    </div>
    @else
    <div class="text-center py-16 text-muted-foreground">
        No images found in uploads.
    </div>
    @endif

</div>