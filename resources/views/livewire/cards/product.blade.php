<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Services\CartService;

new class extends Component {
    public Product $product;
    public string $class = '';
    public bool $adding = false;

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
        } catch (\Throwable $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to cart.',
                'type' => 'error',
            ]);
        } finally {
            $this->adding = false;
        }
    }

    public function hasDiscount(): bool
    {
        return $this->product->original_price > $this->product->price;
    }

    public function discount(): int
    {
        $original = $this->product->original_price;
        $price = $this->product->price;

        return $original > $price ? (int) round((($original - $price) / $original) * 100) : 0;
    }
};
?>

<div
    class="group flex flex-col h-full p-2 sm:p-3.5 md:p-5 gap-3.5 border-[0.25px] rounded-xs overflow-hidden {{ $class }}">
    <!-- Product Image -->
    <div class="relative w-full max-h-44 sm:max-h-60 md:max-h-72 overflow-hidden rounded-md">
        <a href="{{ route('products.show', $product->slug) }}" class="block h-full" aria-label="View {{ $product->name }}">
            <img src="{{ $product->image ? Storage::url($product->image) : asset('images/404-image.png') }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110" loading="lazy"
                onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'" />
        </a>

        <!-- Badge -->
        <div class="absolute top-2 left-2">
            @if (!empty($product->highlight) && $product->highlight !== 'new')
                <div
                    class="bg-primary text-white text-[10px] sm:text-xs md:text-sm font-medium capitalize px-1.5 py-0.5 rounded-md">
                    {{ ucfirst($product->highlight) }}
                </div>
            @elseif ($product->status !== 'out_of_stock' && $this->hasDiscount())
                <div
                    class="bg-green-600 text-white text-[10px] sm:text-xs md:text-sm font-medium uppercase px-1.5 py-0.5 rounded-md">
                    {{ $this->discount() }}% Off
                </div>
            @endif
        </div>

        <!-- Hover Actions -->
        <div
            class="absolute left-0 bottom-0 w-full flex justify-center gap-1 sm:gap-2 pb-1 sm:pb-2 transform translate-y-full transition-transform duration-300 group-hover:translate-y-0">
            <button wire:click="add" wire:loading.attr="disabled"
                class="btn bg-primary-dark hover:bg-opacity-95 text-white text-[10px] sm:text-xs md:text-sm px-2 sm:px-3 py-1 rounded-md transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center min-w-[70px] sm:min-w-[90px] md:min-w-[120px] min-h-[28px] sm:min-h-[32px] md:min-h-[36px]"
                aria-label="Add {{ $product->name }} to cart" @disabled($product->status === 'out_of_stock')>

                <span wire:loading.remove wire:target="add">Add</span>

                <div wire:loading wire:target="add" class="flex items-center gap-1 text-[10px] sm:text-xs md:text-sm">
                    <x-icons.spinner class="inline size-3 animate-spin -mt-0.5" />
                    Adding...
                </div>
            </button>
        </div>
    </div>

    <!-- Product Info -->
    <div class="space-y-2">
        <div class="space-y-0.5">
            @if ($product->category)
                <p class=" text-[10px] sm:text-xs md:text-sm">{{ $product->category->name }}</p>
            @endif
            <a href="{{ route('products.show', $product->slug) }}">
                <h3
                    class="h7 font-montserrat capitalize hover:text-primary group-hover:underline line-clamp-1 text-xs sm:text-sm md:text-base transition-all">
                    {{ $product->name }}
                </h3>
            </a>
        </div>

        <!-- Pricing -->
        <div class="flex gap-1 sm:gap-2 items-center text-xs sm:text-sm md:text-base font-semibold">
            <span class="text-dark">৳ {{ number_format($product->price, 2) }}</span>
            @if ($this->hasDiscount())
                <span class="line-through text-gray-500 text-[10px] sm:text-xs md:text-sm opacity-75">
                    ৳{{ number_format($product->original_price, 2) }}
                </span>
            @endif
        </div>
    </div>
</div>
