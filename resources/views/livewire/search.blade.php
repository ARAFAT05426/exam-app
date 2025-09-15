<?php

use App\Services\CompareService;
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use App\Models\Product;

new class extends Component {
    public string $search = '';
    public $results = [];
    public bool $open = false;

    public function mount()
    {
        $this->loadProducts();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    private function loadProducts()
    {
        $query = Product::query()
            ->activeInStock()
            ->with(['category', 'brand']);

        if (strlen($this->search) >= 2) {
            $query
                ->where(
                    fn($q) => $q
                        ->where('name', 'like', "%{$this->search}%")
                        ->orWhere('sku', 'like', "%{$this->search}%")
                        ->orWhereRelation('category', 'name', 'like', "%{$this->search}%")
                        ->orWhereRelation('brand', 'name', 'like', "%{$this->search}%"),
                )
                ->orderByDesc('sales')
                ->limit(8);
        } else {
            $query->latest()->limit(4);
        }

        $this->results = $query->get();
        $this->open = true;
    }

    public function search()
    {
        if (strlen($this->search) >= 2) {
            return redirect()->route('products.index', ['q' => $this->search]);
        }
    }

    public function add_to_compare($productId, CompareService $compare): void
    {
        // Fetch the product by ID
        $product = Product::find($productId);

        if (!$product) {
            $this->dispatch('alert', [
                'message' => 'Product not found.',
                'type' => 'error',
            ]);
            return;
        }

        if ($compare->check($product)) {
            $this->dispatch('alert', [
                'message' => 'This product is already in your compare list.',
                'type' => 'info',
            ]);
            return;
        }

        try {
            $compare->add($product);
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

    #[On('resetSearch')]
    public function clear()
    {
        $this->reset(['search', 'results', 'open']);
        $this->loadProducts();
    }
}; ?>

<div x-data x-cloak x-show="$store.search.open" x-transition.opacity.duration.300ms
    @keydown.escape.window="$store.search.close()" class="fixed inset-0 z-50 flex-center">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/25 backdrop-blur-md" aria-hidden="true" x-transition.opacity
        @click="$store.search.close()"></div>

    <!-- Search Panel -->
    <dialog open aria-labelledby="search-title"
        class="relative size-full md:w-3/4 lg:w-1/2 md:h-3/4 flex flex-col bg-light rounded-sm shadow"
        x-transition.scale.duration.300ms>

        <!-- Header -->
        <header class="sticky top-0 bg-light flex-between px-5 md:px-8 py-3.5 md:py-5 border-b-0.25 rounded-sm z-1">
            <h2 id="search-title" class="h7">Search Products</h2>
            <button @click="$store.search.close()" aria-label="Close search"
                class="w-8 h-8 flex-center rounded-full hover:border-0.25">
                ✕
            </button>
        </header>

        <!-- Input -->
        <div class="bg-light px-5 md:px-8 py-2.5 md:py-3.5 border-b-0.25 z-1">
            <form wire:submit.prevent="search" role="search"
                class="flex items-center w-full border-0.25 overflow-hidden">
                <label for="search-box" class="sr-only">Search products</label>
                <input id="search-box" wire:model.live.debounce.300ms="search" type="search"
                    placeholder="Search products..." aria-label="Search products" autofocus autocomplete="search"
                    class="flex-1 px-4 py-2 bg-transparent border-none outline-none focus:ring-0" />
                <button type="submit" aria-label="Submit search"
                    class="px-4 text-opacity-75 border-l-0.25 hover:text-primary">
                    <x-icons.search class="size-3.5 md:size-5" />
                </button>
            </form>
        </div>

        <!-- Skeleton Loader -->
        <div wire:loading.delay wire:target="search,clear,loadProducts" class="px-5 md:px-8 py-3.5 md:py-5"
            aria-hidden="true">
            <div class="grid grid-cols-1 md:grid-cols-2">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex items-center gap-2.5 py-2.5 animate-pulse">
                        <div class="w-14 h-12 bg-gray-200 rounded-xs"></div>
                        <div class="flex-1 space-y-2">
                            <div class="h-4 bg-gray-200 rounded-xs w-3/4"></div>
                            <div class="h-3 bg-gray-200 rounded-xs w-1/4"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <!-- Results -->
        <div wire:loading.remove wire:target="search,clear,loadProducts"
            class="flex-1 overflow-y-auto px-5 md:px-8 py-3.5 md:py-5">
            @if ($results && count($results))
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-0.25">
                    @foreach ($results as $product)
                        @php
                            $isLastRow = $loop->iteration > count($results) - ($loop->count % 2 == 0 ? 2 : 1);
                        @endphp
                        <li class="@unless ($isLastRow) border-b-0.25 @endunless">
                            <article class="flex items-center gap-1.5 py-3.5 px-2 transition">

                                <!-- Product image -->
                                <div
                                    class="w-16 md:w-20 h-12 md:h-14 mr-1.5 border-0.25 rounded overflow-hidden flex-shrink-0">
                                    @if ($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center" aria-hidden="true">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2
                                                       l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20
                                                       h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product info -->
                                <div class="flex-1 space-y-1.5">
                                    <a href="{{ route('products.show', $product->slug) }}">
                                        <h3 class="font-open_sans font-medium capitalize">
                                            {{ $product->short_name ?? Str::limit($product->name, 40) }}
                                        </h3>
                                    </a>
                                    <p class="text-sm text-primary">
                                        <b>৳</b> {{ number_format($product->price, 2) }}
                                    </p>
                                </div>

                                <!-- Add to Compare Button -->
                                @if (Route::is('compare'))
                                    <button type="button" title="Add to compare"
                                        wire:click="add_to_compare({{ $product->id }})"
                                        class="btn-primary py-2.5 px-1.5 text-sm rounded-sm">
                                        <x-icons.compare class="size-3.5" />
                                    </button>
                                @endif
                            </article>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="py-10 des text-center italic" role="status" aria-live="polite">
                    {{ $search && strlen($search) >= 2 ? "No products found for \"$search\"" : 'Showing latest products' }}
                </p>
            @endif
        </div>
    </dialog>
</div>
