<?php

use Livewire\Volt\Component;
use App\Models\Product;

new class extends Component {
    public Product $product;
    public $average_rating = 0;
    public $total_reviews = 0;

    public function mount(Product $product)
    {
        $this->product = $product;
        $this->loadReviewStats();
    }

    public function loadReviewStats()
    {
        $reviews = $this->product->reviews()->where('status', 'approved');
        $this->total_reviews = $reviews->count();
        $this->average_rating = $this->total_reviews > 0 ? round($reviews->avg('rating'), 1) : 0;
    }

    public function with()
    {
        return [
            'final_price' => $this->final_price(),
            'discount' => $this->discount(),
            'out_of_stock' => $this->product->status === 'out_of_stock' || $this->product->stock <= 0,
            'star_rating' => $this->star_rating(),
        ];
    }

    private function final_price()
    {
        if ($this->product->discount <= 0) {
            return $this->product->price;
        }

        return $this->product->discount_type === 'percent' ? $this->product->price * (1 - $this->product->discount / 100) : $this->product->price - $this->product->discount;
    }

    private function discount()
    {
        if ($this->product->discount <= 0) {
            return 0;
        }

        return $this->product->discount_type === 'percent' ? $this->product->discount : round(($this->product->discount / $this->product->price) * 100, 1);
    }

    private function star_rating()
    {
        $rating = (float) $this->average_rating;
        return [
            'filled' => floor($rating),
            'half' => $rating - floor($rating) >= 0.5 ? 1 : 0,
            'empty' => 5 - floor($rating) - ($rating - floor($rating) >= 0.5 ? 1 : 0),
        ];
    }

    public function addToCart()
    {
        if (!$this->out_of_stock) {
            $this->dispatch('product-added-to-cart', productId: $this->product->id);
        }
    }

    public function addToWishlist()
    {
        $this->dispatch('product-added-to-wishlist', productId: $this->product->id);
    }
}; ?>

<div
    class="group relative p-2.5 md:p-3.5 space-y-2.5 border-0.25 rounded-sm hover:shadow-sm transition-all duration-300
    overflow-hidden">
    <!-- Product Image with Overlay Actions -->
    <div class="relative aspect-[5/4] overflow-hidden">
        <!-- Badges -->
        <div class="absolute top-1.5 md:top-2.5 left-1.5 md:left-2.5 flex flex-col gap-1.5 z-1">
            {{-- Highlight Badge --}}
            @if ($product->highlight && ($product->highlight === 'bestseller' || $discount == 0))
                <span
                    class="bg-gradient-to-r {{ $product->highlight === 'featured' ? 'from-purple-400 to-pink-400' : ($product->highlight === 'new' ? 'from-green-400 to-emerald-400' : 'from-orange-400 to-red-400') }} text-white text-center text-xxs md:text-xs font-bold px-1.5 md:px-2 py-0.5 md:py-1 shadow rounded-xs">
                    {{ $product->highlight === 'featured' ? '⭐ Featured' : ($product->highlight === 'new' ? '🆕 New' : '🔥 Bestseller') }}
                </span>
            @endif

            {{-- Discount Badge --}}
            @if ($discount > 0)
                <span
                    class="bg-red-500 text-white text-center text-xxs md:text-xs font-bold px-1.5 md:px-2 py-0.5 md:py-1 shadow rounded-xs">
                    -{{ number_format($discount, 0) }}% OFF
                </span>
            @endif
        </div>

        <!-- Wishlist Button -->
        <button wire:click="addToWishlist"
            class="absolute top-1.5 md:top-2.5 right-1.5 md:right-2.5 bg-white/75 backdrop-blur p-1.5 border-0.25 shadow-sm rounded-sm opacity-0 z-1 group-hover:opacity-100 transition-all duration-300">
            <svg class="size-2.5 sm:size-3.5 md:size-5 hover:text-red-500 transition-colors" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>

        <!-- Product Image -->
        <img src="{{ $product->image }}" alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">

        <!-- Overlay Gradient -->
        <div
            class="absolute inset-0 bg-gradient-to-t from-black/10 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
        </div>
    </div>

    <!-- Product Info -->
    <div class="space-y-0.5 md:space-y-1.5">
        <!-- Category -->
        @if ($product->category)
            <span class="inline-flex items-center gap-0.5 des capitalize">
                <p class="inline scale-110">▣</p>
                {{ $product->category->name }}
            </span>
        @endif

        <!-- Product Name -->
        <h3 class="h6 font-open_sans font-bold line-clamp-1 capitalize">{{ $product->name }}</h3>

        <!-- Price -->
        <div class="flex gap-1.5 tracking-wide">
            <span class="h7 font-open_sans">৳ {{ number_format($this->final_price(), 2) }}</span>
            @if ($discount > 0)
                <span class="des font-medium line-through">৳ {{ number_format($product->price, 2) }}</span>
            @endif
        </div>

        <!-- Rating & Sales -->
        <div class="flex flex-wrap md:flex-nowrap items-center justify-between">
            <div class="flex items-center gap-1.5">
                @if ($total_reviews > 0)
                    <div class="flex text-yellow-400">
                        {{-- Filled Stars --}}
                        @for ($i = 0; $i < $star_rating['filled']; $i++)
                            <svg class="size-2.5 sm:size-3.5 md:size-5 fill-current" viewBox="0 0 20 20">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor

                        {{-- Half Star --}}
                        @if ($star_rating['half'])
                            <svg class="size-5" viewBox="0 0 20 20">
                                <defs>
                                    <linearGradient id="half-star-{{ $product->id }}">
                                        <stop offset="50%" style="stop-color:#FBBF24;stop-opacity:1" />
                                        <stop offset="50%" style="stop-color:#E5E7EB;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                                <path fill="url(#half-star-{{ $product->id }})"
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endif

                        {{-- Empty Stars --}}
                        @for ($i = 0; $i < $star_rating['empty']; $i++)
                            <svg class="size-2.5 sm:size-3.5 md:size-5 fill-current text-gray-300" viewBox="0 0 20 20">
                                <path
                                    d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                        @endfor
                    </div>
                    <span class="des">• {{ $total_reviews }}
                        {{ $total_reviews == 1 ? 'review' : 'reviews' }}</span>
                @else
                    <div class="flex items-center gap-1.5">
                        <div class="flex text-gray-300">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="size-2.5 sm:size-3.5 md:size-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                            @endfor
                        </div>
                    </div>
                @endif
            </div>
            @if ($product->sales > 0)
                <span class="des">{{ $product->sales }} sold</span>
            @endif
        </div>

        <!-- Action Button -->
        <div class="pt-1.5">
            <button wire:click="addToCart" @disabled($out_of_stock) class="w-full btn-primary px-3.5 py-2.5 ">
                {{ $out_of_stock ? '🚫 Out of Stock' : '🛒 Add to Cart' }}
            </button>
        </div>
    </div>
</div>
