<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistService
{
    public function all()
    {
        return Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();
    }

    public function add(Product $product)
    {
        $item = Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return $item;
    }

    public function remove(Product $product)
    {
        $item = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->delete();
        }

        return $item;
    }

    public function check(Product $product): bool
    {
        return Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->exists();
    }

    public function clear()
    {
        return Wishlist::where('user_id', Auth::id())->delete();
    }

    public function count(): int
    {
        return Wishlist::where('user_id', Auth::id())->count();
    }

    public function toArray()
    {
        return $this->all()->map(fn($item) => [
            'id' => $item->product->id,
            'name' => $item->product->name,
            'price' => $item->product->price,
            'image' => $item->product->image,
        ])->toArray();
    }
}
