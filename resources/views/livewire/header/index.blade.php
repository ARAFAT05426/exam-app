<?php
use Livewire\Volt\Component;
use App\Models\ProductBrand;
use App\Services\CartService;
use App\Services\WishlistService;

new class extends Component {
    public array $items = [];
    public array $brands = [];
    public array $cart = ['count' => 0, 'total' => 0];

    // Option 1: Make it a computed property (Recommended)
    public function getCartProperty(): array
    {
        $cart = app(CartService::class);

        return [
            'count' => $cart->count(),
            'total' => $cart->total(),
        ];
    }

    public function getWishlistCountProperty(): int
    {
        return app(WishlistService::class)->count();
    }

    // Option 2: Initialize cart data on mount
    public function mount(): void
    {
        $this->loadCart();
    }

    public function loadCart(): void
    {
        $cart = app(CartService::class);
        $this->cart = [
            'count' => $cart->count(),
            'total' => $cart->total(),
        ];
    }

    private function current(string $url): bool
    {
        return request()->url() === $url;
    }
};
?>

<header>
    <section class="container flex items-center justify-between py-1.5 md:py-2.5">
        <div class="flex items-center gap-1">
            <x-icons.location class="-mt-0.5 size-3.5 md:size-5" />
            <span class="des truncate">{{ $site_setting->address ?? 'Address not set' }}</span>
        </div>

        <div class="flex items-center gap-1.5">
            <div class="flex items-center gap-2.5">
                <div class="flex items-center gap-1.5">
                    <x-icons.track class="-mt-0.5 size-3.5 md:size-5" />
                    <a href="{{ route('track-order') }}" class="des whitespace-nowrap">Track Order</a>
                </div>
            </div>

            <!-- Vertical Divider -->
            <div class="h-3.5 w-px border-r"></div>

            <div class="flex items-center gap-2.5">
                <div class="flex items-center gap-0.5">
                    <span class="des truncate">ENG</span>
                    <x-icons.down class="-mt-0.5 size-2.5 md:size-3.5 rotate-90" />
                </div>
            </div>
        </div>
    </section>
    <hr class="border-t-0.25">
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
            class="hidden md:flex items-center w-full max-w-sm px-1.5 py-1 border-0.25 transition-all">
            <input type="text" placeholder="Search For Products...."
                class="flex-1 bg-transparent text-sm md:text-base border-none outline-none focus:ring-0" />
            <span class="btn-primary px-2.5 py-2 cursor-pointer">
                <x-icons.search class="size-3.5 md:size-5" />
            </span>
        </div>

        <div class="flex items-center gap-0.5 sm:gap-1.5 md:gap-2.5">
            <!-- Account -->
            @guest
                <a href="{{ route('login') }}" class="group hidden md:flex items-center gap-1.5 transition-all duration-300"
                    aria-label="Login to Account">
                    <x-icons.user class="mt-0.5 size-3.5 md:size-8" />
                    <div class="text-left">
                        <h6 class="font-medium transition-all">
                            Account
                        </h6>
                        <p class="text-xsm sm:text-xxs md:text-xs transition-all">
                            Login or Register
                        </p>
                    </div>
                </a>
            @else
                <a href="{{ route('dashboard.index') }}"
                    class="group hidden md:flex items-center gap-2 px-3.5 py-2.5 rounded-sm border transition-all duration-300"
                    aria-label="Go to Dashboard">
                    <x-icons.user class="size-3.5 md:size-8" />
                    <div class="text-left flex-1">
                        <h6 class="text-xs font-open_sans font-medium transition-all">
                            Dashboard
                        </h6>
                        <p class="text-xxs transition-colors">
                            Hi, {{ Str::limit(auth()->user()->name, 12, '...') }}
                        </p>
                    </div>
                    <span class="ml-0.5 group-hover:translate-x-0.5 transition-all">
                        ⟩
                    </span>
                </a>
            @endguest

            <a href="#" class="relative px-0.5 sm:px-1.5 md:px-2.5 border-r-0.25 md:border-x-0.25">
                <x-icons.heart class="size-5 sm:size-6 md:size-8 lg:size-10 group-hover:text-primary transition-all" />
                <div class="absolute -top-1.5 left-1.5 size-3.5 md:size-5 flex-center bg-primary text-white text-xsm md:text-xs rounded-full"
                    aria-label="{{ $this->wishlistCount }} items in wishlist">
                    {{ $this->wishlistCount ?? 0 }}
                </div>
            </a>

            <button x-data @click="$store.cart.toggle()"
                class="relative group flex items-center gap-0.5 transition-all">
                <div class="relative">
                    <x-icons.bag class="-mt-0.5 size-6 md:size-8 lg:size-10 group-hover:text-primary transition-all" />
                    <div class="absolute -top-1.5 -left-0.5 size-3.5 md:size-5 flex-center bg-primary text-white text-xsm md:text-xs rounded-full"
                        aria-label="{{ $this->cart['count'] }} items in cart">
                        {{ $this->cart['count'] ?? 0 }}
                    </div>
                </div>

                <!-- Cart total price -->
                <div>
                    <p class="text-left text-xsm sm:text-xxs md:text-xs">My Cart</p>
                    <p
                        class="font-medium text-xxs sm:text-xs lg:text-sm text-center text-opacity-85 group-hover:text-primary transition-all">
                        <b>৳</b> {{ number_format($this->cart['total'], 2) }}
                    </p>
                </div>
            </button>
        </div>
    </section>
    <hr>
    <section>

    </section>
</header>
