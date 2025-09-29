<?php

use App\Services\WishlistService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use App\Services\CartService;
use Livewire\Volt\Component;
use App\Models\Product;

new #[Layout('layouts.guest')] class extends Component {
    #[Computed]
    public function wishlistItems()
    {
        return app(WishlistService::class)->all();
    }

    public function add_to_cart(CartService $cart, $id): void
    {
        try {
            $product = Product::findOrFail($id);

            if ($product->stock <= 0) {
                $this->dispatch('alert', [
                    'message' => 'This product is out of stock.',
                    'type' => 'warning',
                ]);
                return;
            }

            if ($cart->check($product)) {
                $this->dispatch('alert', [
                    'message' => 'This product is already in your cart.',
                    'type' => 'info',
                ]);
                return;
            }

            $cart->add($product);

            $this->dispatch('cart-updated');
            $this->dispatch('cart-count-updated');
            $this->dispatch('open-cart');
        } catch (\Throwable $e) {
            \Log::error('Failed to add product to cart', [
                'product_id' => $id,
                'error' => $e->getMessage(),
            ]);

            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to cart.',
                'type' => 'error',
            ]);
        } finally {
            $this->adding = false;
        }
    }

    public function remove_from_wishlist(WishlistService $wishlist, $id): void
    {
        try {
            $product = Product::findOrFail($id); // get the product model
            $wishlist->remove($product);
            $this->dispatch('wishlist-count-updated');
        } catch (\Throwable $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while removing from wishlist.',
                'type' => 'error',
            ]);
        }
    }
}; ?>

<main>
    <x-common.breadcrumb :title="'Wishlist'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Wishlist']]" />

    <section class="py-8 md:py-12 xl:py-16">
        <div class="container">

            @if ($this->wishlistItems->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <tbody class="divide-y">
                            @foreach ($this->wishlistItems as $item)
                                <tr class="">
                                    <!-- Remove Button -->
                                    <td class="px-3.5 py-3 text-center">

                                        <span># {{ $item->product->id }}</span>
                                    </td>

                                    <!-- Product Image -->
                                    <td class="px-3.5 py-3">
                                        <a href="{{ route('products.show', $item->product->id) }}">
                                            <img src="{{ Storage::url($item->product->image) }}"
                                                alt="{{ $item->product->name }}"
                                                class="w-20 sm:w-24 md:w-28 h-12 sm:h-16 md:h-20 object-cover rounded-sm">
                                        </a>
                                    </td>

                                    <!-- Product Name -->
                                    <td class="px-3.5 py-3">
                                        <a href="{{ route('products.show', $item->product->id) }}"
                                            class="font-montserrat font-medium capitalize">
                                            {{ $item->product->name }}
                                        </a>
                                    </td>

                                    <!-- Product Price -->
                                    <td class="px-3.5 py-3">
                                        <b>৳</b> {{ number_format($item->product->price, 2) }}
                                    </td>

                                    <!-- Stock Status -->
                                    <td class="px-3.5 py-3">
                                        <span
                                            class="text-sm italic {{ $item->product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $item->product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </td>

                                    <!-- Add to Cart Button -->
                                    <td class="px-3.5 py-3">
                                        <div class="flex items-center gap-3.5">
                                            @if ($item->product->stock > 0)
                                                <button wire:click="add_to_cart({{ $item->product->id }})"
                                                    class="p-1.5 btn-primary rounded-sm">
                                                    <x-icons.bag class="size-3.5 md:size-5" />
                                                </button>
                                            @else
                                                <button
                                                    class="p-2.5 bg-gray-400 text-white rounded cursor-not-allowed flex items-center gap-2"
                                                    disabled>
                                                    <i class="rt-basket-shopping"></i> Add To Cart
                                                </button>
                                            @endif
                                            <button wire:click="remove_from_wishlist({{ $item->product->id }})"
                                                class="text-red-500 hover:text-red-800 font-bold"
                                                title="Remove from Wishlist">
                                                ✕
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex-center flex-col gap-1.5 md:gap-2.5 lg:gap-3.5 py-16">
                    <div class="w-fit flex-center p-3.5 md:p-5 border-0.25 rounded-full">
                        <svg class="size-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="h5 font-semibold">Your wishlist is empty</h3>
                    <p class="max-w-sm mx-auto des text-center">Save items you love to your wishlist. Review them
                        anytime
                        and easily move them to your cart.</p>

                    <a href="{{ route('products.index') }}" class="btn-primary px-5 py-2.5 rounded-sm">
                        Continue Shopping
                    </a>
                </div>
            @endif

        </div>
    </section>
</main>
