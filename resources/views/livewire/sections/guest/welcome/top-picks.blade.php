<?php

use Livewire\Volt\Component;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

new class extends Component {
    public Collection $topSelling;
    public Collection $trending;
    public Collection $recent;

    public function mount(): void
    {
        $this->loadProducts();
    }

    protected function loadProducts(): void
    {
        $this->topSelling = $this->getProductsBy('sales');
        $this->trending = $this->getProductsBy('views');
        $this->recent = $this->getProductsBy('created_at');
    }

    protected function getProductsBy(string $column): Collection
    {
        return Product::query()->where('status', 'active')->orderByDesc($column)->limit(4)->get();
    }
}; ?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16 border-t-0.25">
    @php
        $sections = [
            'topSelling' => 'top-selling',
            'trending' => 'trending',
            'recent' => 'recent',
        ];
    @endphp
    <div class="container grid grid-cols-3 gap-8">
        @foreach ($sections as $products => $keyPrefix)
            <div class="space-y-8">
                <div class="flex-between">
                    <h2 class="relative h4">{{ ucwords(str_replace('-', ' ', $keyPrefix)) }}
                        <span class="absolute bottom-1.5 left-0.5 w-2/5 h-1 bg-primary bg-opacity-75"></span>
                    </h2>

                    <a href="{{ route('products.index', ['sort' => $products === 'topSelling' ? 'sales' : ($products === 'trending' ? 'views' : 'newest')]) }}"
                        class="text-sm hover:text-primary transition-all">
                        View all
                    </a>
                </div>
                <div class="flex flex-col gap-4">
                    @foreach ($$products as $product)
                        <livewire:cards.product-list-item :key="'{$keyPrefix}-' . $product->id" :product="$product" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

</section>
