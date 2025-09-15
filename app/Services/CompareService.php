<?php

namespace App\Services;

use App\Models\Product;

class CompareService
{
    protected $session = 'compare.items';

    // Get all items in compare
    public function all()
    {
        return session($this->session, []);
    }

    // Add product to compare
    public function add(Product $product)
    {
        $compare = $this->all();

        if (!isset($compare[$product->id])) {
            $compare[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
            ];
        }

        session([$this->session => $compare]);
        return $compare[$product->id];
    }

    // Remove product from compare
    public function remove($id)
    {
        $compare = $this->all();
        $removed = $compare[$id] ?? null;
        unset($compare[$id]);
        session([$this->session => $compare]);
        return $removed;
    }

    // Check if product is in compare
    public function check(Product $product): bool
    {
        $compare = $this->all();
        return isset($compare[$product->id]);
    }

    // Clear all compare items
    public function clear()
    {
        $items = $this->all();
        session()->forget($this->session);
        return $items;
    }

    // Count items in compare
    public function count()
    {
        return count($this->all());
    }

    // Convert to array
    public function toArray()
    {
        return array_values($this->all());
    }
}
