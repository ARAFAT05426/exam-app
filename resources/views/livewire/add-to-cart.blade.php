<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Services\CartService;

new class extends Component {
    public $product;
    public $quantity = 1;
    public $adding = false;
    public $success = false;
    public $inCart = false;
    public $cartQuantity = 0;
    public string $class = '';

    protected $listeners = ['add-to-cart-updated' => 'check'];

    public function mount($product)
    {
        $this->product = $product;
        $this->check();
    }

    public function check()
    {
        $cartService = app(CartService::class);
        $cartItem = $cartService->all()[$this->product->id] ?? null;

        $this->inCart = !is_null($cartItem);
        $this->cartQuantity = $cartItem['quantity'] ?? 0;
    }

    public function increment()
    {
        $this->quantity = min($this->quantity + 1, $this->product->stock);
    }

    public function decrement()
    {
        $this->quantity = max($this->quantity - 1, 1);
    }

    public function addToCart(CartService $cart)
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
            $this->success = true;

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
        $this->check();
    }
};
?>

<div class="{{ $class }}">
    @if ($inCart)
        <div class="w-full max-w-xs">
            <div class="px-3.5 py-2 bg-green-100 text-green-700 border-0.25 border-green-500 rounded-sm">
                Already <b class="mx-0.5 font-playfair">{{ $cartQuantity }}</b> product added to cart successfully!
            </div>
        </div>
    @else
        <div class="w-4/5 flex items-center border-0.25 rounded-xs">
            <button wire:click="decrement" class="px-3.5 py-1.5 text-xl font-playfair border-r-0.25"
                @disabled($product->stock < 1)>
                <p class="-translate-y-0.5">-</p>
            </button>
            <input type="number" wire:model="quantity" min="1" max="{{ $product->stock }}"
                class="w-full text-center border-none focus:ring-0" @disabled($product->stock < 1)>
            <button wire:click="increment" class="px-3.5 py-1.5 text-xl font-playfair border-l-0.25"
                @disabled($product->stock < 1)>+</button>
        </div>
    @endif

    @unless ($inCart)
        <button wire:click="addToCart" wire:loading.attr="disabled" @class([
            'w-full btn-primary px-5 py-2.5 rounded-xs text-sm transition-all',
            'bg-primary-600 hover:bg-primary-700 text-white' => $product->stock > 0,
            'bg-gray-400 text-gray-700 cursor-not-allowed' => $product->stock < 1,
        ])
            @disabled($product->stock < 1 || $adding)>

            <span wire:loading.remove wire:target="addToCart">
                {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
            </span>
            <span wire:loading wire:target="addToCart" class="">
                <div class="flex-center gap-1.5">
                    <x-icons.spinner class="size-5 animate-spin" />
                    Adding...
                </div>
            </span>
        </button>
    @endunless
</div>

@if ($success)
    <div class="p-3.5 bg-green-100 text-green-700 rounded-xs text-sm">
        Product added to cart successfully!
    </div>
@endif
