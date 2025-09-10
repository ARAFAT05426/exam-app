<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class Cart extends Component
{
    protected $listeners = ['updated' => '$refresh'];

    public function updateQuantity($id, $quantity, CartService $cart)
    {
        $cart->update($id, $quantity);
        $this->dispatch('updated'); // Changed from emit to dispatch
        $this->dispatch('update_count');
    }

    public function removeItem($id, CartService $cart)
    {
        $cart->remove($id);
        $this->dispatch('updated'); // Changed from emit to dispatch
        $this->dispatch('update_count'); // Changed from emit to dispatch
    }

    public function clearCart(CartService $cart)
    {
        $cart->clear();
        $this->dispatch('updated'); // Changed from emit to dispatch
        $this->dispatch('update_count');
    }

    public function render(CartService $cart)
    {
        return view('livewire.cart', [
            'items' => $cart->toArray(),
            'total' => $cart->total(),
        ]);
    }
}
