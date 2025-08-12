<?php

namespace App\Livewire\Pages\Guest\Store;

use Livewire\Component;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;

class Show extends Component
{
    public Product $product;
    public $related;
    public $quantity = 1;
    public $adding = false;
    public $success = false;
    public $activeTab = 'description';
    public $selectedVariation = null;
    public $selectedOptions = [];

    public function mount(Product $product, $related): void
    {
        $this->product = $product->load('category', 'brand');
        $this->related = $related;

        // Increment view count
        DB::table('products')->where('id', $product->id)->increment('views');

        // Initialize selected options if product has variations
        if ($this->hasVariations()) {
            $this->initializeVariationOptions();
        }
    }

    public function initializeVariationOptions(): void
    {
        $variations = $this->product->variations ?? [];
        if (!empty($variations)) {
            foreach ($variations as $variation) {
                if (isset($variation['options'])) {
                    foreach ($variation['options'] as $option) {
                        if (isset($option['name']) && !isset($this->selectedOptions[$option['name']])) {
                            $this->selectedOptions[$option['name']] = $option['values'][0] ?? null;
                        }
                    }
                }
            }
            $this->updateSelectedVariation();
        }
    }

    public function updateSelectedVariation(): void
    {
        if (!$this->hasVariations()) return;

        $variations = $this->product->variations ?? [];
        foreach ($variations as $variation) {
            $match = true;
            if (isset($variation['options'])) {
                foreach ($variation['options'] as $option) {
                    if (($this->selectedOptions[$option['name']] ?? null) !== ($option['selected'] ?? null)) {
                        $match = false;
                        break;
                    }
                }
            }
            if ($match) {
                $this->selectedVariation = $variation;
                return;
            }
        }
        $this->selectedVariation = null;
    }

    public function updatedSelectedOptions(): void
    {
        $this->updateSelectedVariation();
    }

    public function hasVariations(): bool
    {
        return !empty($this->product->variations);
    }

    public function addToCart(CartService $cart): void
    {
        $product = $this->getSelectedProduct();

        if ($product->stock < 1) {
            $this->dispatch('alert', [
                'message' => 'This product is out of stock.',
                'type' => 'warning',
            ]);
            return;
        }

        $this->adding = true;

        try {
            $cart->add($product, $this->quantity, $this->selectedOptions);

            $this->dispatch('cart-updated');
            $this->dispatch('update-cart-count');
            $this->success = true;
            $this->dispatch('open-cart');
        } catch (\Exception $e) {
            $this->dispatch('alert', [
                'message' => 'Something went wrong while adding to cart.',
                'type' => 'error',
            ]);
        }

        $this->adding = false;
    }

    public function getSelectedProduct()
    {
        if ($this->selectedVariation) {
            $variationProduct = Product::find($this->selectedVariation['product_id'] ?? null);
            return $variationProduct ?? $this->product;
        }
        return $this->product;
    }

    public function increment(): void
    {
        $product = $this->getSelectedProduct();
        $this->quantity = min($this->quantity + 1, $product->stock);
    }

    public function decrement(): void
    {
        $this->quantity = max($this->quantity - 1, 1);
    }

    public function hasDiscount(): bool
    {
        $product = $this->getSelectedProduct();
        return ($product->original_price ?? $product->price + $product->discount) > $product->price;
    }

    public function discountPercentage(): int
    {
        $product = $this->getSelectedProduct();
        $original = $product->original_price ?? $product->price + $product->discount;
        $current = $product->price;

        if ($original <= $current || $original == 0) {
            return 0;
        }

        return (int) round((($original - $current) / $original) * 100);
    }

    public function getCurrentPrice()
    {
        $product = $this->getSelectedProduct();
        return $product->price;
    }

    public function getOriginalPrice()
    {
        $product = $this->getSelectedProduct();
        return $product->original_price ?? $product->price + $product->discount;
    }

    public function render()
    {
        return view('livewire.pages.guest.store.show');
    }
}
