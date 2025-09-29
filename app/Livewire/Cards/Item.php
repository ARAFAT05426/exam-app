<?php

namespace App\Livewire\Cards;

use App\Models\Product;
use App\Services\{CartService, CompareService, WishlistService};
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
        $this->loadReviewStats();
        $this->calculatePricing();
        $this->out_of_stock = $this->product->status === 'out_of_stock' || $this->product->stock <= 0;
        $this->star_rating = $this->getStarRating();
        $this->in_wishlist = $wishlist->check($this->product);
    }

    private function loadReviewStats(): void
    {
        $reviews = $this->product->reviews()->where('status', 'approved');
        $this->total_reviews = $reviews->count();
        $this->average_rating = $this->total_reviews > 0 ? round($reviews->avg('rating'), 1) : 0;
    }

    private function calculatePricing(): void
    {
        if ($this->product->discount <= 0) {
            $this->final_price = $this->product->price;
            $this->discount = 0;
            return;
        }

        $isPercent = $this->product->discount_type === 'percent';
        $this->final_price = $isPercent
            ? $this->product->price * (1 - $this->product->discount / 100)
            : $this->product->price - $this->product->discount;

        $this->discount = $isPercent
            ? $this->product->discount
            : round(($this->product->discount / $this->product->price) * 100, 1);
    }

    private function getStarRating(): array
    {
        $filled = floor($this->average_rating);
        $hasHalf = ($this->average_rating - $filled) >= 0.5;

        return [
            'filled' => $filled,
            'half' => $hasHalf ? 1 : 0,
            'empty' => 5 - $filled - ($hasHalf ? 1 : 0),
        ];
    }

    public function add_to_cart(CartService $cart): void
    {
        if ($this->out_of_stock) {
            $this->alert('This product is out of stock.', 'warning');
            return;
        }

        if ($cart->check($this->product)) {
            $this->alert('This product is already in your cart.', 'info');
            return;
        }

        $this->performAction(fn() => $cart->add($this->product), 'cart');
    }

    public function add_to_wishlist(WishlistService $wishlist): void
    {
        if ($wishlist->check($this->product)) {
            $this->alert('This product is already in your wishlist.', 'info');
            return;
        }

        $this->performAction(function () use ($wishlist) {
            $wishlist->add($this->product);
            $this->in_wishlist = true;
        }, 'wishlist');
    }

    public function remove_from_wishlist(WishlistService $wishlist): void
    {
        try {
            $wishlist->remove($this->product);
            $this->in_wishlist = false;
            $this->dispatch('wishlist-updated');
            $this->dispatch('wishlist-count-updated');
        } catch (\Throwable $e) {
            $this->alert('Something went wrong while removing from wishlist.', 'error');
        }
    }

    public function add_to_compare(CompareService $compare): void
    {
        if ($compare->check($this->product)) {
            $this->alert('This product is already in your compare list.', 'info');
            return;
        }

        try {
            $compare->add($this->product);
            $this->dispatch('compare-updated');
            $this->dispatch('compare-count-updated');
            $this->alert('Product added to compare list.', 'success');
        } catch (\Throwable $e) {
            $this->alert('Something went wrong while adding to compare list.', 'error');
        }
    }

    private function performAction(callable $action, string $type): void
    {
        $this->adding = true;

        try {
            $action();
            $this->dispatch("{$type}-updated");
            $this->dispatch("{$type}-count-updated");
            $this->dispatch("open-{$type}");
        } catch (\Throwable $e) {
            $this->alert("Something went wrong while adding to {$type}.", 'error');
        } finally {
            $this->adding = false;
        }
    }

    private function alert(string $message, string $type): void
    {
        $this->dispatch('alert', ['message' => $message, 'type' => $type]);
    }

    public function render()
    {
        return view('livewire.cards.item');
    }
}
