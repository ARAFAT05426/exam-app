<?php
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use App\Models\Product;

new class extends Component {
    public string $search = '';
    public $results = [];
    public bool $open = false;

    public function mount()
    {
        // When the search opens initially, show latest products
        $this->loadLatest();
    }

    public function updatedSearch()
    {
        $this->searchProducts();
    }

    public function searchProducts()
    {
        if (strlen($this->search) < 2) {
            $this->loadLatest();
            return;
        }

        $this->results = Product::query()
            ->activeInStock()
            ->with(['category', 'brand'])
            ->where(
                fn($query) => $query
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('sku', 'like', "%{$this->search}%")
                    ->orWhereRelation('category', 'name', 'like', "%{$this->search}%")
                    ->orWhereRelation('brand', 'name', 'like', "%{$this->search}%"),
            )
            ->orderBy('sales', 'desc')
            ->limit(8)
            ->get();

        $this->open = true;
    }

    private function loadLatest()
    {
        $this->results = Product::query()->activeInStock()->latest()->limit(4)->get();
        $this->open = true;
    }

    public function select($id)
    {
        $product = Product::find($id);
        return $product ? $this->redirect(route('products.show', $product->slug)) : null;
    }

    public function search()
    {
        if (strlen($this->search) >= 2) {
            return $this->redirect(route('products.index', ['q' => $this->search]));
        }
    }

    public function clear()
    {
        $this->reset(['search', 'results', 'open']);
        $this->loadLatest();
    }

    #[On('resetSearch')]
    public function resetSearch()
    {
        $this->clear();
    }
}; ?>

<div x-data x-cloak x-show="$store.search.open" x-transition.opacity.duration.300ms
    @keydown.escape.window="$store.search.close()" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/25 backdrop-blur" x-transition.opacity @click="$store.search.close()"></div>

    <!-- Search Panel -->
    <div class="relative size-full md:w-3/4 lg:w-1/2 md:h-3/4 flex flex-col bg-light rounded-xs shadow-md"
        x-transition.scale.duration.300ms>
        <!-- Header -->
        <div class="sticky top-0 bg-light flex-between px-5 md:px-8 py-3.5 md:py-5 border-b-0.25 z-1">
            <h2 class="text-lg font-semibold">Search Products</h2>
            <button @click="$store.search.close()"
                class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100">
                ✕
            </button>
        </div>

        <!-- Input -->
        <div class="bg-light px-5 md:px-8 py-3.5 md:py-5 border-b-0.25 z-1">
            <form wire:submit.prevent="search" class="flex items-center w-full border-0.25 overflow-hidden">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search products..." autofocus
                    autocomplete="search"
                    class="flex-1 px-4 py-2 bg-transparent border-none outline-none focus:ring-0" />
                <button type="submit" class="px-4 text-opacity-75 border-l-0.25 hover:text-primary">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M21 21L16.65 16.65M11 6C13.7614 6 16 8.23858 16 11M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                </button>
            </form>
        </div>

        <div wire:loading.delay wire:target="search,clear,resetSearch,searchProducts,loadLatest"
            class="px-5 md:px-8 py-3.5 md:py-5">
            @for ($i = 0; $i < 6; $i++)
                <div class="flex items-center gap-2.5 py-1.5 border-b-0.25 animate-pulse">
                    <div class="w-14 h-12 bg-gray-200 rounded-xs"></div>
                    <div class="flex-1 space-y-2">
                        <div class="h-4 bg-gray-200 rounded-xs w-3/4"></div>
                        <div class="h-3 bg-gray-200 rounded-xs w-1/4"></div>
                    </div>
                </div>
            @endfor
        </div>

        <!-- Results -->
        <div class="flex-1 overflow-y-auto px-5 md:px-8 py-3.5 md:py-5">
            @if ($results && count($results))
                @foreach ($results as $product)
                    <div wire:click="select({{ $product->id }})"
                        class="flex items-center gap-3 py-3 border-b-0.25 cursor-pointer hover:bg-gray-50 transition">
                        <div class="w-16 h-14 mr-2.5 border-0.25 rounded overflow-hidden flex-shrink-0">
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h4 class="font-medium">{{ Str::limit($product->name, 40) }}</h4>
                            <span class="text-sm font-semibold text-primary">
                                ৳{{ number_format($product->price, 2) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="py-10 des text-center italic">
                    {{ $search && strlen($search) >= 2 ? "No products found for \"$search\"" : 'Showing latest products' }}
                </p>
            @endif
        </div>
    </div>
</div>
