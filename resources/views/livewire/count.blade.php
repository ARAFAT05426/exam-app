<?php

use Livewire\Volt\Component;
use App\Services\CartService;

new class extends Component {
    protected $listeners = ['update_count' => '$refresh'];

    public function getCountProperty(): int
    {
        return app(CartService::class)->count();
    }

    public function getTotalProperty(): float
    {
        return app(CartService::class)->total(); // Make sure your CartService has a total() method
    }
};

?>

<button x-data @click="$store.cart.toggle()"
    class="relative flex-center flex-col space-y-0.5 hover:text-primary transition-all">
    <x-icons.bag class="size-6 md:size-8 lg:size-10" />

    <!-- Item count badge -->
    <div class="absolute -top-2 -right-2 size-3.5 md:size-5 flex-center bg-primary text-white text-xsm md:text-xs rounded-full"
        aria-label="{{ $this->count }} items in cart">
        {{ $this->count ?? 0 }}
    </div>

    <!-- Total price -->
    <div class="text-xsm md:text-xs text-center font-medium opacity-85">
        ৳ {{ number_format($this->total, 2) }}
    </div>
</button>
