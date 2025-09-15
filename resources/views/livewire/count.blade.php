<?php

namespace App\Livewire;

use Livewire\Volt\Component;
use App\Services\CartService;
use App\Services\WishlistService;
use App\Services\CompareService;

new class extends Component {
    protected $listeners = [
        'cart-count-updated' => '$refresh',
        'wishlist-count-updated' => '$refresh',
        'compare-count-updated' => '$refresh',
    ];

    public function getCartCountProperty(): int
    {
        return app(CartService::class)->count();
    }

    public function getCartTotalProperty(): float
    {
        return app(CartService::class)->total();
    }

    public function getWishlistCountProperty(): int
    {
        return app(WishlistService::class)->count();
    }

    public function getCompareCountProperty(): int
    {
        return app(CompareService::class)->count();
    }
}; ?>


<div class="flex items-center space-x-4">

    <!-- Cart Button -->
    <button x-data @click="$store.cart.toggle()"
        class="relative flex-center flex-col space-y-0.5 hover:text-primary transition-all">
        <x-icons.bag class="size-6 md:size-8 lg:size-10" />

        <!-- Cart count badge -->
        <div class="absolute -top-2 -right-2 size-3.5 md:size-5 flex-center bg-primary text-white text-xsm md:text-xs rounded-full"
            aria-label="{{ $this->cartCount }} items in cart">
            {{ $this->cartCount ?? 0 }}
        </div>

        <!-- Cart total price -->
        <div class="text-xsm md:text-xs text-center font-medium opacity-85">
            ৳ {{ number_format($this->cartTotal, 2) }}
        </div>
    </button>

    <!-- Wishlist Button -->
    <a href="{{ route('wishlist') }}">
        <button x-data @click="$store.wishlist.toggle()"
            class="relative flex-center flex-col space-y-0.5 hover:text-primary transition-all">
            <x-icons.heart class="size-6 md:size-8 lg:size-10" />

            <!-- Wishlist count badge -->
            <div class="absolute -top-2 -right-2 size-3.5 md:size-5 flex-center bg-red-500 text-white text-xsm md:text-xs rounded-full"
                aria-label="{{ $this->wishlistCount }} items in wishlist">
                {{ $this->wishlistCount ?? 0 }}
            </div>
        </button>
    </a>

    <!-- Compare Button -->
    <a href="{{ route('compare') }}">
        <button x-data @click="$store.compare.toggle()"
            class="relative flex-center flex-col space-y-0.5 hover:text-primary transition-all">
            <x-icons.compare class="size-6 md:size-8 lg:size-10" />

            <!-- Compare count badge -->
            <div class="absolute -top-2 -right-2 size-3.5 md:size-5 flex-center bg-blue-500 text-white text-xsm md:text-xs rounded-full"
                aria-label="{{ $this->compareCount }} items in compare">
                {{ $this->compareCount ?? 0 }}
            </div>
        </button>
    </a>


</div>
