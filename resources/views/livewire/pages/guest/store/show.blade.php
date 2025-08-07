<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Services\CartService;

new class extends Component {
    public Product $product;
    public $related;
    public int $quantity = 1;
    public bool $adding = false;
    public bool $success = false;

    public function mount(Product $product, $related): void
    {
        $this->product = $product;
        $this->related = $related;
    }

    public function add(CartService $cart): void
    {
        if ($this->product->stock < 1) {
            $this->dispatch('alert', [
                'message' => 'This product is out of stock.',
                'type' => 'warning',
            ]);
            return;
        }

        $this->adding = true;

        try {
            $cart->add($this->product, $this->quantity);

            $this->dispatch('updated');
            $this->dispatch('update_count');
            $this->success = true;
            $this->dispatch('open-cart'); // Optional: open cart drawer if you have one
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to cart.',
                'type' => 'error',
            ]);
        }

        $this->adding = false;
    }

    public function increment(): void
    {
        $this->quantity = min($this->quantity + 1, $this->product->stock);
    }

    public function decrement(): void
    {
        $this->quantity = max($this->quantity - 1, 1);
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

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 md:gap-8 lg:gap-10">
            <!-- Product Images -->
            <div class="space-y-5">
                <!-- Main Image -->
                <div class="relative rounded-xs overflow-hidden">
                    <img src="{{ asset($product->image ?? 'images/placeholder-product.png') }}" alt="{{ $product->name }}"
                        class="w-full h-auto object-cover aspect-4/3">

                    {{-- Stock Status Badge --}}
                    <div class="absolute top-2.5 left-2.5 space-y-1.5">
                        {{-- Discount Badge --}}
                        @if ($this->hasDiscount())
                            <span class="flex-center bg-red-100 text-red-800 px-3.5 py-1.5 text-sm rounded-xs">
                                {{ $this->discount() }}% OFF
                            </span>
                        @endif
                    </div>

                </div>

                <!-- Thumbnail Gallery -->
                <div class="grid grid-cols-4 gap-3">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="rounded-xs overflow-hidden cursor-pointer">
                            <img src="{{ asset($product->image ?? 'images/placeholder-product.png') }}"
                                alt="{{ $product->name }}" class="w-full h-auto object-cover aspect-video">
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Product Info -->
            <div class="space-y-2.5">
                <h1 class="h4 font-playfair capitalize line-clamp-3">
                    {{ $product->name }}
                </h1>

                @if ($product->stock > 0)
                    <p class="des text-green-600 font-semibold mt-1">
                        In stock ({{ $product->stock }} items)
                    </p>
                @else
                    <p class="des text-red-600 font-semibold mt-1">
                        Out of stock
                    </p>
                @endif

                <!-- Price -->
                <div class="h6">
                    @if ($this->hasDiscount())
                        <div class="flex items-center gap-3">
                            <span class="line-through opacity-75">
                                ${{ number_format($this->product->original_price ?? $this->product->price + $this->product->discount, 2) }}
                            </span>
                            <span class="">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        </div>
                    @else
                        <span class="">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    @endif
                </div>

                <div class="w-4/5">
                    {{ $product->description }}
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-center gap-2">
                        <x-icons.track class="-mt-0.5 size-5" />
                        <span class="des">
                            Estimate Shipping Time: 3 — 5 Days
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="-mt-0.5 size-5" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12.4472 1.10557C12.1657 0.964809 11.8343 0.964809 11.5528 1.10557L3.55279 5.10557C3.214 5.27496 3 5.62123 3 6V12C3 14.6622 3.86054 16.8913 5.40294 18.7161C6.92926 20.5218 9.08471 21.8878 11.6214 22.9255C11.864 23.0248 12.136 23.0248 12.3786 22.9255C14.9153 21.8878 17.0707 20.5218 18.5971 18.7161C20.1395 16.8913 21 14.6622 21 12V6C21 5.62123 20.786 5.27496 20.4472 5.10557L12.4472 1.10557ZM5 12V6.61803L12 3.11803L19 6.61803V12C19 14.1925 18.305 15.9635 17.0696 17.425C15.8861 18.8252 14.1721 19.9803 12 20.9156C9.82786 19.9803 8.11391 18.8252 6.93039 17.425C5.69502 15.9635 5 14.1925 5 12ZM16.7572 9.65323C17.1179 9.23507 17.0714 8.60361 16.6532 8.24284C16.2351 7.88207 15.6036 7.9286 15.2428 8.34677L10.7627 13.5396L8.70022 11.5168C8.30592 11.1301 7.67279 11.1362 7.28607 11.5305C6.89935 11.9248 6.90549 12.5579 7.29978 12.9446L10.1233 15.7139C10.3206 15.9074 10.5891 16.0106 10.8651 15.9991C11.1412 15.9876 11.4002 15.8624 11.5807 15.6532L16.7572 9.65323Z"
                                fill="currentColor"></path>
                        </svg>
                        <span class="des">
                            100% secure payment
                        </span>
                    </div>
                </div>

                <!-- Add to Cart -->
                <div class="space-y-3.5">
                    <livewire:add-to-cart class="w-3/5 flex items-center gap-2.5" :product="$product" />
                    <!-- Wishlist & Compare -->
                    <div class="w-3/4 flex items-center gap-2.5">
                        {{-- <button class="w-full flex items-center gap-2.5 hover:text-primary-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            Add to Wishlist
                        </button> --}}
                        {{-- <button class="w-full flex items-center gap-2.5 hover:text-primary-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Compare
                        </button> --}}
                    </div>
                    @if ($success)
                        <div class="p-3.5 bg-green-100 text-green-700 rounded-xs text-sm">
                            Product added to cart successfully!
                        </div>
                    @endif

                </div>

                <!-- SKU & Availability -->
                <div class="flex items-center gap-3.5">
                    <span class="des"><b>SKU:</b> {{ $product->sku ?? 'N/A' }}</span>
                </div>

                <!-- Dimensions & Weight -->
                {{-- <div class="pt-3 text-sm space-y-1.5">
                    @if ($product->weight)
                        <div>Weight: <span class="font-medium">{{ $product->weight }} kg</span></div>
                    @endif
                    @if ($product->length || $product->width || $product->height)
                        <div>
                            Dimensions:
                            <span class="font-medium">
                                {{ $product->length ?? '-' }} x {{ $product->width ?? '-' }} x
                                {{ $product->height ?? '-' }} cm
                            </span>
                        </div>
                    @endif
                </div> --}}
            </div>
        </div>

        <!-- Related Products -->
        @if ($related->count() > 0)
            <div class="mt-16">
                <h2 class="text-2xl font-bold mb-6">Related Products</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($related as $item)
                        {{-- <x-product-card :product="$item" /> --}}
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
