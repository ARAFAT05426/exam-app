<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Services\CartService;

new class extends Component {
    public Product $product;
    public string $class = '';

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    public function hasDiscount(): bool
    {
        return ($this->product->original_price ?? $this->product->price + $this->product->discount) > $this->product->price;
    }

    public function discount(): int
    {
        $original = $this->product->original_price ?? $this->product->price + $this->product->discount;
        $current = $this->product->price;

        if ($original <= $current || $original == 0) {
            return 0;
        }

        return (int) round((($original - $current) / $original) * 100);
    }
};
?>

<div class="group flex gap-3.5 {{ $class }}">
    <!-- Image -->
    <div class="flex-shrink-0 size-16 rounded-sm overflow-hidden">
        <a href="{{ route('products.show', $product) }}" class="relative block h-full" aria-label="{{ $product->name }}">
            @php
                $image = filter_var($product->image, FILTER_VALIDATE_URL)
                    ? $product->image
                    : asset('images/404-image.png');
            @endphp
            <img class="w-full h-full object-cover" src="{{ $image }}" alt="{{ $product->name }}" loading="lazy"
                width="96" height="96"
                onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'" />
            <span
                class="absolute top-1.5 left-1.5 text-xxs tracking-widest bg-red-100 text-red-800 px-1.5 py-0.5 rounded-sm">
                -{{ $this->discount() }}%
            </span>
        </a>
    </div>

    <!-- Content -->
    <div class="flex-grow">
        <!-- Title -->
        <a href="{{ route('products.show', $product) }}">
            <h2
                class="h6 font-playfair capitalize hover:text-primary group-hover:underline line-clamp-1 transition-all">
                {{ $product->name }}
            </h2>
        </a>

        <!-- Pricing -->
        <div class="flex items-center gap-2">
            <span class="text-base font-semibold text-gray-900">
                ${{ number_format($product->price, 2) }}
            </span>

            @if ($this->hasDiscount())
                @php
                    $original = $product->original_price ?? $product->price + $product->discount;
                @endphp
                <s class="des">
                    ${{ number_format($original, 2) }}
                </s>
            @endif
        </div>

    </div>
</div>
