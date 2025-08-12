<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    public $product;
    public $images = [];
    public $productName;
    public $hasDiscount;
    public $discount;
    public $highlight;
    public $highlightClass;

    public function mount($product)
    {
        $this->product = $product;
        $this->productName = $product->name ?? 'Product';

        // Prepare image URLs with Storage::url()
        $rawImages = array_filter(array_merge([$product->image ?? null], $product->gallery_images ?? []), fn($img) => !empty($img));

        $this->images = array_map(fn($img) => Storage::url($img), $rawImages);

        // Discount logic
        $this->hasDiscount = $this->checkDiscount();
        $this->discount = $this->calculateDiscount();

        // Highlight logic
        $this->highlight = $product->highlight ?? '';
        $this->highlightClass = $this->getHighlightClass($this->highlight);
    }

    protected function checkDiscount(): bool
    {
        return $this->product->discount && $this->product->discount > 0;
    }

    protected function calculateDiscount(): int
    {
        if (!$this->hasDiscount) {
            return 0;
        }

        if ($this->product->discount_type === 'percent') {
            return (int) round($this->product->discount);
        }

        if ($this->product->price > 0) {
            return (int) round(($this->product->discount / $this->product->price) * 100);
        }

        return 0;
    }

    protected function getHighlightClass(string $highlight): string
    {
        $classes = [
            'new' => 'bg-green-100 text-green-800',
            'sale' => 'bg-red-100 text-red-800',
            'featured' => 'bg-yellow-100 text-yellow-800',
            'limited' => 'bg-purple-100 text-purple-800',
        ];

        return $classes[strtolower($highlight)] ?? 'bg-blue-100 text-blue-800';
    }
};
?>

<div x-data="{ active: 0, images: @js($images) }" class="space-y-5">
    <!-- Main Image -->
    <div class="relative border-0.25 rounded-xs overflow-hidden">
        <div class="relative w-full aspect-3/2 cursor-pointer">
            <img x-bind:src="images[active]" src="{{ $images[0] ?? '' }}" alt="{{ $productName }}"
                onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'"
                class="w-full h-full object-cover transition-all duration-300" />

            <!-- Badges -->
            <div class="absolute top-2.5 left-2.5 space-y-1.5">
                @if ($hasDiscount)
                    <span class="flex-center bg-red-100 text-red-800 px-3.5 py-1.5 text-sm font-semibold rounded-xs">
                        {{ $discount }}% OFF
                    </span>
                @endif
                @if ($highlight)
                    <span
                        class="flex-center px-3.5 py-1.5 text-sm font-semibold capitalize rounded-xs {{ $highlightClass }}">
                        {{ $highlight }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Thumbnail Gallery -->
    <div class="grid grid-cols-4 gap-3.5">
        @foreach (array_slice($images, 0, 4) as $index => $image)
            <div class="aspect-[4/3] border-0.25 rounded-xs overflow-hidden cursor-pointer transition-all duration-300 hover:border-primary"
                @click="active = {{ $index }}" :class="{ 'border-primary': active === {{ $index }} }">
                <img src="{{ $image }}" alt="{{ $productName }}"
                    onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'"
                    class="w-full h-full object-cover" />
            </div>
        @endforeach
    </div>
</div>
