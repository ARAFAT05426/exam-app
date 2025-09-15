<?php

use Livewire\Volt\Component;
use App\Services\CartService;
use App\Services\WishlistService;

new class extends Component {
    protected $listeners = [
        'cart-count-updated' => '$refresh',
        'wishlist-count-updated' => '$refresh',
    ];

    // Cart count
    public function getCartCountProperty(): int
    {
        return app(CartService::class)->count();
    }

    // Cart total
    public function getCartTotalProperty(): float
    {
        return app(CartService::class)->total();
    }

    // Wishlist count
    public function getWishlistCountProperty(): int
    {
        return app(WishlistService::class)->count();
    }
}; ?>

<section class="container flex items-center justify-between gap-3.5 py-1.5">
    <button class="inline-block md:hidden">
        <x-icons.menu class="-mt-0.5 size-5 sm:size-6" />
    </button>

    <!-- Logo -->
    <a href="{{ route('home') }}">
        <x-common.application-logo class="h-12 sm:h-14 md:h-16 lg:h-20 w-auto text-primary shrink-0" />
    </a>

    <!-- Search Box -->
    <div @click="$store.search.toggle()"
        class="hidden md:flex items-center w-full max-w-sm px-1.5 py-1 border-0.25 rounded-sm transition-all">
        <input type="text" placeholder="Search For Products...."
            class="flex-1 bg-transparent text-sm md:text-base border-none outline-none focus:ring-0" />
        <span class="px-1.5 border-l-0.25 cursor-pointer">
            <x-icons.search class="size-3.5 md:size-5" />
        </span>
    </div>

    <div class="flex items-center gap-0.5 sm:gap-1.5 md:gap-2.5">
        <!-- Account -->
        <livewire:header.partial.account />

        <!-- Wishlist -->
        <a href="#" class="relative px-0.5 sm:px-1.5 md:px-2.5 border-r-0.25 md:border-x-0.25">
            <x-icons.heart class="size-5 sm:size-6 md:size-8 lg:size-10 group-hover:text-primary transition-all" />
            <div class="absolute -top-1.5 left-1.5 size-3.5 md:size-5 flex-center bg-primary text-white text-xsm md:text-xs rounded-full"
                aria-label="{{ $this->wishlistCount }} items in wishlist">
                {{ $this->wishlistCount }}
            </div>
        </a>

        <!-- Cart -->
        <button x-data @click="$store.cart.toggle()" class="relative group flex items-center gap-0.5 transition-all">
            <div class="relative">
                <x-icons.bag class="-mt-0.5 size-6 md:size-8 lg:size-10 group-hover:text-primary transition-all" />
                <div class="absolute -top-1.5 -left-0.5 size-3.5 md:size-5 flex-center bg-primary text-white text-xsm md:text-xs rounded-full"
                    aria-label="{{ $this->cartCount }} items in cart">
                    {{ $this->cartCount }}
                </div>
            </div>

            <!-- Cart total price -->
            <div>
                <p class="text-left text-xsm sm:text-xxs md:text-xs">My Cart</p>
                <p
                    class="font-medium text-xxs sm:text-xs lg:text-sm text-center text-opacity-85 group-hover:text-primary transition-all">
                    <b>৳</b> {{ number_format($this->cartTotal, 2) }}
                </p>
            </div>
        </button>
    </div>
</section>
