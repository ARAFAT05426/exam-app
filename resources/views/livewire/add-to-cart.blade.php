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
                Already <b class="mx-0.5 font-montserrat">{{ $cartQuantity }}</b> product added to cart successfully!
            </div>
        </div>
    @else
        <div class="w-full md:w-4/5 flex items-center border-0.25 rounded-xs">
            <button wire:click="decrement" class="px-3.5 py-1.5 text-xl font-montserrat border-r-0.25"
                @disabled($product->stock < 1)>
                <p class="-translate-y-0.5">-</p>
            </button>
            <input type="number" wire:model="quantity" min="1" max="{{ $product->stock }}"
                class="w-full text-center border-none focus:ring-0" @disabled($product->stock < 1)>
            <button wire:click="increment" class="px-3.5 py-1.5 text-xl font-montserrat border-l-0.25"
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

    @if ($site_setting->whatsapp_number)
        <a href="https://wa.me/{{ ltrim($site_setting->whatsapp_number, '+') }}" target="_blank"
            class="w-full flex items-center justify-center gap-2 px-5 py-2.5 rounded-xs bg-blue-600 hover:bg-blue-700 text-white text-sm transition-all">
            <svg class="size-5" viewBox="0 0 24 24" fill="none">
                <path
                    d="M17 3.33782C15.5291 2.48697 13.8214 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22C17.5228 22 22 17.5228 22 12C22 10.1786 21.513 8.47087 20.6622 7"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                <path d="M8 12H8.009M11.991 12H12M15.991 12H16" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span>Live Chat</span>
        </a>
    @endif
</div>



@if ($success)
    <div class="p-3.5 bg-green-100 text-green-700 rounded-xs text-sm">
        Product added to cart successfully!
    </div>
@endif
