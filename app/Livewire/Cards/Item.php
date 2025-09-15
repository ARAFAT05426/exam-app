<?php

namespace App\Livewire\Cards;

use App\Models\Product;
use App\Services\CartService;
use App\Services\CompareService;
use App\Services\WishlistService;
use Livewire\Component;

class Item extends Component
{
    public Product $product;

    public float $final_price = 0;
    public float|int $discount = 0;
    public bool $out_of_stock = false;
    public array $star_rating = [];

    public float $average_rating = 0;
    public int $total_reviews = 0;

    public bool $in_wishlist = false;
    public bool $adding = false;

    public function mount(Product $product, WishlistService $wishlist): void
    {
        $this->product = $product;

        // load reviews
        $this->loadReviewStats();

        // price & stock
        $this->final_price = $this->calculateFinal();
        $this->discount = $this->calculateDiscount();
        $this->out_of_stock = $this->product->status === 'out_of_stock' || $this->product->stock <= 0;
        $this->star_rating = $this->calculateStar();

        // wishlist status
        $this->in_wishlist = $wishlist->check($this->product);
    }

    private function loadReviewStats(): void
    {
        $reviews = $this->product->reviews()->where('status', 'approved');
        $this->total_reviews = $reviews->count();
        $this->average_rating = $this->total_reviews > 0 ? round($reviews->avg('rating'), 1) : 0;
    }

    private function calculateFinal(): float
    {
        if ($this->product->discount <= 0) {
            return $this->product->price;
        }

        return $this->product->discount_type === 'percent'
            ? $this->product->price * (1 - $this->product->discount / 100)
            : $this->product->price - $this->product->discount;
    }

    private function calculateDiscount(): float|int
    {
        if ($this->product->discount <= 0) {
            return 0;
        }

        return $this->product->discount_type === 'percent'
            ? $this->product->discount
            : round(($this->product->discount / $this->product->price) * 100, 1);
    }

    private function calculateStar(): array
    {
        $rating = (float) $this->average_rating;

        return [
            'filled' => floor($rating),
            'half' => $rating - floor($rating) >= 0.5 ? 1 : 0,
            'empty' => 5 - floor($rating) - ($rating - floor($rating) >= 0.5 ? 1 : 0),
        ];
    }

    public function add_to_cart(CartService $cart): void
    {
        if ($this->out_of_stock) {
            $this->dispatch('alert', [
                'message' => 'This product is out of stock.',
                'type' => 'warning',
            ]);
            return;
        }

        if ($cart->check($this->product)) {
            $this->dispatch('alert', [
                'message' => 'This product is already in your cart.',
                'type' => 'info',
            ]);
            return;
        }

        $this->adding = true;

        try {
            $cart->add($this->product);

            $this->dispatch('cart-updated');
            $this->dispatch('cart-count-updated');
            $this->dispatch('open-cart');
        } catch (\Throwable $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to cart.',
                'type' => 'error',
            ]);
        } finally {
            $this->adding = false;
        }
    }

    public function add_to_wishlist(WishlistService $wishlist): void
    {
        if ($wishlist->check($this->product)) {
            $this->dispatch('alert', [
                'message' => 'This product is already in your wishlist.',
                'type' => 'info',
            ]);
            return;
        }

        $this->adding = true;

        try {
            $wishlist->add($this->product);
            $this->in_wishlist = true;

            $this->dispatch('wishlist-updated');
            $this->dispatch('wishlist-count-updated');
            $this->dispatch('open-wishlist');
        } catch (\Throwable $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to wishlist.',
                'type' => 'error',
            ]);
        } finally {
            $this->adding = false;
        }
    }

    public function remove_from_wishlist(WishlistService $wishlist): void
    {
        try {
            $wishlist->remove($this->product);
            $this->in_wishlist = false;

            $this->dispatch('wishlist-updated');
            $this->dispatch('wishlist-count-updated');
        } catch (\Throwable $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while removing from wishlist.',
                'type' => 'error',
            ]);
        }
    }

    public function add_to_compare(CompareService $compare): void
    {
        if ($compare->check($this->product)) {
            $this->dispatch('alert', [
                'message' => 'This product is already in your compare list.',
                'type' => 'info',
            ]);
            return;
        }

        try {
            $compare->add($this->product);
            $this->dispatch('compare-updated');
            $this->dispatch('compare-count-updated');
            $this->dispatch('alert', [
                'message' => 'Product added to compare list.',
                'type' => 'success',
            ]);
        } catch (\Throwable $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to compare list.',
                'type' => 'error',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.cards.item');
    }
}
