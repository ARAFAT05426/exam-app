<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class Cart extends Component
{
    protected $listeners = ['cart-updated' => '$refresh'];

    public function updateQuantity($id, $quantity, CartService $cart)
    {
        $cart->update($id, $quantity);
        $this->dispatch('cart-updated');
        $this->dispatch('cart-count-updated');
    }

    public function removeItem($id, CartService $cart)
    {
        $cart->remove($id);
        $this->dispatch('cart-updated');
        $this->dispatch('cart-count-updated');
    }

    public function clearCart(CartService $cart)
    {
        $cart->clear();
        $this->dispatch('cart-updated');
        $this->dispatch('cart-count-updated');
    }

    public function render(CartService $cart)
    {
        return view('livewire.cart', [
            'items' => $cart->toArray(),
            'total' => $cart->total(),
        ]);
    }
}
