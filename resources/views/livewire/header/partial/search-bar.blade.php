<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Url;
use App\Models\Product;

new class extends Component {
    #[Url(as: 'q')]
    public string $search = '';

    public $results = [];
    public bool $open = false;

    public function updated()
    {
        $this->searchProducts();
    }

    public function searchProducts()
    {
        if (strlen($this->search) < 2) {
            $this->reset(['results', 'open']);
            return;
        }

        $this->results = Product::query()
            ->activeInStock()
            ->with(['category', 'brand'])
            ->where(function ($query) {
                $query
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('sku', 'like', "%{$this->search}%")
                    ->orWhere('short_description', 'like', "%{$this->search}%")
                    ->orWhereRelation('category', 'name', 'like', "%{$this->search}%")
                    ->orWhereRelation('brand', 'name', 'like', "%{$this->search}%");
            })
            ->orderBy('sales', 'desc')
            ->orderBy('views', 'desc')
            ->limit(8)
            ->get();

        // Show dropdown if search length >= 2, regardless of results count
        $this->open = strlen($this->search) >= 2;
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
    }

    public function close()
    {
        $this->open = false;
    }
}; ?>

<div class="relative w-full max-w-screen-md z-5">
    <!-- Search Input -->
    <form wire:submit.prevent="search" class="bg-light text-dark flex items-center border-0.25 rounded-lg relative">
        <input wire:model.live.debounce.300ms="search" wire:focus="searchProducts" type="text" name="search"
            placeholder="Search for product..." autocomplete="off"
            class="w-full pl-5 md:pl-8 py-3 md:py-4 text-sm md:text-base bg-transparent outline-none border-none focus:ring-0" />

        @if ($search)
            <button type="button" wire:click="clear" class="px-0.5 hover:text-primary" aria-label="Clear search">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif

        <button type="submit" class="px-1.5 md:px-3.5 border-l-0.25 text-dark/75 hover:text-primary"
            aria-label="Search">
            <svg class="w-6 md:w-8 h-4 md:h-5 lg:h-7 -ml-1" fill="none" stroke="currentColor" stroke-width="1.5"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </button>
    </form>

    <!-- Dropdown Results -->
    @if ($open)
        <div class="absolute top-full left-0 right-0 mt-1.5 bg-light text-dark max-h-80 border-0.25 rounded overflow-y-auto"
            wire:click.outside="close">
            @if ($results->count())
                @foreach ($results as $product)
                    <div wire:click="select({{ $product->id }})"
                        class="flex items-center px-5 py-3.5 hover:bg-gray-50 cursor-pointer border-b-0.25 last:border-0">
                        <!-- Product Image -->
                        <div
                            class="w-10 md:w-14 h-8 md:h-12 mr-2.5 border-0.25 rounded-sm overflow-hidden flex-shrink-0">
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                    onerror="this.onerror=null; this.src='{{ asset('images/404-image.png') }}'"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="size-5 des" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="flex-1 min-w-0">
                            <h4 class="h8 capitalize line-clamp-1">{{ Str::limit($product->name, 25) }}</h4>
                            <div class="flex mt-0.5 gap-2.5">
                                <span
                                    class="text-xs md:text-sm font-semibold">${{ number_format($product->price, 2) }}</span>
                                @if ($product->discount > 0)
                                    <span
                                        class="text-xsm md:text-xs line-through opacity-75">${{ number_format($product->price + $product->discount, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- No Results -->
                <p class="py-5 text-center des italic">No products found for "{{ $search }}"</p>
            @endif
        </div>
    @endif

    <!-- Loading Indicator -->
    <div wire:loading wire:target="search"
        class="absolute top-full left-0 right-0 mt-1.5 bg-light border-0.25 rounded-xs">
        <div class="px-5 py-3.5 text-center">
            <div class="flex-center gap-2.5">
                <x-icons.spinner class="size-5 animate-spin" />
                <span class="des">Searching...</span>
            </div>
        </div>
    </div>
</div>
