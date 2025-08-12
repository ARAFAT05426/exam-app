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
        $this->topSelling = $this->productsBy('sales');
        $this->trending = $this->productsBy('views');
        $this->recent = $this->productsBy('created_at');
    }

    protected function productsBy(string $column): Collection
    {
        return Product::query()->where('status', 'active')->orderByDesc($column)->limit(4)->get();
    }
};
?>

<section class="py-8 sm:py-10 md:py-12 xl:py-16">
    @php
        $sections = [
            'topSelling' => 'top-selling',
            'trending' => 'trending',
            'recent' => 'recent',
        ];
    @endphp

    <div class="container">
        @if ($topSelling->isEmpty() && $trending->isEmpty() && $recent->isEmpty())
            <div class="text-center py-12">
                <p class="des text-center italic">No products available at the moment.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($sections as $products => $keyPrefix)
                    @if (!$$products->isEmpty())
                        <div class="space-y-6">
                            <div class="flex justify-between items-center">
                                <h2 class="relative text-xl font-semibold">
                                    {{ ucwords(str_replace('-', ' ', $keyPrefix)) }}
                                    <span
                                        class="absolute bottom-0.5 left-0 w-2/5 h-1 bg-primary bg-opacity-75 rounded"></span>
                                </h2>
                                <a href="{{ route('products.index', ['sort' => $products === 'topSelling' ? 'sales' : ($products === 'trending' ? 'views' : 'newest')]) }}"
                                    class="text-sm des hover:text-primary transition-colors duration-200">
                                    View all
                                </a>
                            </div>

                            <div class="flex flex-col gap-4">
                                @foreach ($$products as $product)
                                    <livewire:cards.product-list-item :key="'' . $keyPrefix . '-' . $product->id" :product="$product" />
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</section>
