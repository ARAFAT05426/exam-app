<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    protected $session = 'cart.items';

    public function all()
    {
        return session($this->session, []);
    }

    public function add(Product $product, int $quantity = 1)
    {
        $cart = $this->all();

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image, // Add this
                'quantity' => $quantity,
            ];
        }

        session([$this->session => $cart]);
        return $cart[$product->id];
    }

    public function update($id, $quantity)
    {
        $cart = $this->all();

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, $quantity); // Ensure minimum 1
            session([$this->session => $cart]);
            return $cart[$id];
        }

        return null;
    }

    public function remove($id)
    {
        $cart = $this->all();
        $removed = $cart[$id] ?? null;
        unset($cart[$id]);
        session([$this->session => $cart]);
        return $removed;
    }

    public function check(Product $product): bool
    {
        $cart = $this->all();
        return isset($cart[$product->id]);
    }

    public function clear()
    {
        $items = $this->all();
        session()->forget($this->session);
        return $items;
    }

    public function total()
    {
        return collect($this->all())->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function count()
    {
        return collect($this->all())->sum('quantity');
    }

    public function toArray()
    {
        return array_values($this->all());
    }
}
