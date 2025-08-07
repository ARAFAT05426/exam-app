<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Services\CartService;

new class extends Component {
    public Product $product;
    public string $class = '';
    public bool $adding = false;
    public bool $showSuccess = false;

    public function mount(Product $product): void
    {
        $this->product = $product;
    }

    public function add(CartService $cart): void
    {
        if ($this->product->status === 'out_of_stock') {
            $this->dispatch('alert', [
                'message' => 'This product is out of stock.',
                'type' => 'warning',
            ]);
            return;
        }

        if ($cart->check($this->product)) {
            $this->dispatch('alert', [
                'message' => 'This product is already in your cart.',
                'type' => 'info',
            ]);
            return;
        }

        $this->adding = true;

        try {
            $cart->add($this->product);

            $this->dispatch('updated');
            $this->dispatch('update_count');
            $this->dispatch('open-cart');
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to cart.',
                'type' => 'error',
            ]);
        }

        $this->adding = false;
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

<div class="group h-full p-5 flex flex-col gap-3.5 border-0.25 rounded-xs overflow-hidden {{ $class }}">
    <!-- Product Image -->
    <div class="relative h-full max-h-60 overflow-hidden rounded-xs">
        <a href="{{ route('products.show', $product) }}" class="h-full block"
            aria-label="View details for {{ $product->name }}">
            @php
                $image = filter_var($product->image, FILTER_VALIDATE_URL)
                    ? $product->image
                    : asset('images/404-image.png');
            @endphp
            <img src="{{ $image }}" alt="{{ $product->name }}"
                class="size-full object-cover group-hover:scale-110 transition-all duration-300" loading="lazy"
                onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'" />
        </a>

        <!-- Single Badge - Top Left -->
        <div class="absolute top-2.5 left-2.5">
            @if (!empty($product->highlight) && $product->highlight !== 'new')
                <div class="bg-primary text-white text-xs font-medium capitalize px-3 py-1 rounded-xs">
                    {{ ucfirst($product->highlight) }}
                </div>
            @elseif ($product->status !== 'out_of_stock' && $this->hasDiscount())
                <div class="bg-green-600 text-white text-xs font-medium uppercase px-3 py-1 rounded-xs">
                    {{ $this->discount() }}% Off
                </div>
            @endif
        </div>

        <!-- Hover Actions -->
        <div
            class="absolute left-0 bottom-0 translate-y-full w-full flex justify-center gap-2.5 pb-5 transition-all duration-300 group-hover:translate-y-0">
            <button wire:click="add" wire:loading.attr="disabled"
                class="btn bg-dark hover:bg-opacity-95 text-white text-sm px-5 py-1.5 rounded-xs transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center min-w-[120px] min-h-[36px]"
                aria-label="Add {{ $product->name }} to cart" @disabled($product->status === 'out_of_stock')>

                <span wire:loading.remove wire:target="add">
                    Add To Cart
                </span>

                <div wire:loading wire:target="add" class="w-full">
                    <div class="flex items-center gap-1">
                        <x-icons.spinner class="-mt-0.5 size-3.5 animate-spin" />
                        Adding...
                    </div>
                </div>
            </button>
        </div>
    </div>

    <!-- Product Info -->
    <div class="space-y-2.5">
        <div class="space-y-0.5">
            <p class="des">Boyfriend Shirts</p>
            <a href="{{ route('products.show', $product) }}">
                <h3
                    class="h7 font-playfair capitalize hover:text-primary group-hover:underline line-clamp-2 transition-all">
                    {{ $product->name }}
                </h3>
            </a>
        </div>

        <!-- Pricing -->
        <div class="flex gap-1.5 h6">
            <span class="text-dark font-semibold">${{ number_format($product->price, 2) }}</span>

            @if ($this->hasDiscount())
                @php
                    $original = $product->original_price ?? $product->price + $product->discount;
                @endphp
                <span class="line-through text-sm opacity-75">${{ number_format($original, 2) }}</span>
            @endif
        </div>
    </div>
</div>
