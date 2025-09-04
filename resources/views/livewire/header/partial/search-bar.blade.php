<?php
use Livewire\Volt\Component;
use Livewire\Attributes\Url;
use App\Models\Product;

new class extends Component {
    #[Url(as: 'q')]
    public string $search = '';
    public $results = [];
    public bool $open = false;
    public bool $showMobile = false;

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
                    ->orWhereRelation('category', 'name', 'like', "%{$this->search}%")
                    ->orWhereRelation('brand', 'name', 'like', "%{$this->search}%");
            })
            ->orderBy('sales', 'desc')
            ->limit(8)
            ->get();

        $this->open = true;
    }

    public function select($id)
    {
        $product = Product::find($id);
        $this->closeMobile();
        return $product ? $this->redirect(route('products.show', $product->slug)) : null;
    }

    public function search()
    {
        if (strlen($this->search) >= 2) {
            $this->closeMobile();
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

    public function openMobile()
    {
        $this->showMobile = true;
    }

    public function closeMobile()
    {
        $this->showMobile = false;
        $this->reset(['search', 'results', 'open']);
    }
}; ?>

<div class="relative w-full max-w-screen-md">
    <!-- Mobile Search Button -->
    <div class="md:hidden">
        <button wire:click="openMobile" class="p-2 hover:text-primary">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </button>
    </div>

    <!-- Desktop Search -->
    <div class="hidden md:block">
        <form wire:submit.prevent="search"
            class="relative bg-gray-50 text-dark border-0.25 rounded-md flex items-center">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search products..."
                class="w-full px-4 py-3 bg-transparent border-none outline-none focus:ring-0" />

            @if ($search)
                <button type="button" wire:click="clear" class="px-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif

            <button type="submit" class="px-3 border-l hover:text-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>

        <!-- Desktop Results -->
        @if ($open)
            <div class="absolute top-full left-0 right-0 mt-2 bg-light text-dark border-0.25 rounded max-h-80 overflow-y-auto z-5"
                wire:click.outside="close">
                @forelse ($results as $product)
                    <div wire:click="select({{ $product->id }})"
                        class="flex items-center px-4 py-3 hover:bg-gray-50 cursor-pointer border-b last:border-0">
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
                        <div class="flex-1">
                            <h4 class="h7">{{ Str::limit($product->name, 30) }}</h4>
                            <div class="flex gap-2 mt-1">
                                <span class="text-sm font-semibold">${{ number_format($product->price, 2) }}</span>
                                @if ($product->discount > 0)
                                    <span
                                        class="text-sm line-through">${{ number_format($product->price + $product->discount, 2) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center">
                        No products found for "{{ $search }}"
                    </div>
                @endforelse
            </div>
        @endif

        <!-- Desktop Loading Indicator -->
        <div wire:loading wire:target="search"
            class="absolute top-full left-0 right-0 mt-2 bg-light border-0.25 rounded shadow-lg">
            <div class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    Searching...
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Modal -->
    @if ($showMobile)
        <div class="fixed inset-0 md:hidden h-screen w-full z-50">
            <div class="relative bg-light text-dark h-full flex flex-col">
                <!-- Header -->
                <div class="flex items-center justify-between px-5 py-3.5 border-b-0.25">
                    <h3 class="text-lg font-semibold">Search Products</h3>
                    <button wire:click="closeMobile" class="p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Search Form -->
                <div class="p-4 border-b">
                    <form wire:submit.prevent="search" class="border-0.25 rounded flex items-center">
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search products..."
                            autofocus class="w-full px-4 py-3 bg-transparent border-none outline-none focus:ring-0" />

                        @if ($search)
                            <button type="button" wire:click="clear" class="px-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif

                        <button type="submit" class="px-3 border-l">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Results -->
                <div class="flex-1 overflow-y-auto">
                    @if ($search && strlen($search) >= 2)
                        @forelse ($results as $product)
                            <div wire:click="select({{ $product->id }})"
                                class="flex items-center px-4 py-4 hover:bg-gray-50 cursor-pointer border-b last:border-0">
                                <div class="w-14 h-12 mr-2.5 border-0.25 rounded overflow-hidden flex-shrink-0">
                                    @if ($product->image)
                                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="h7">{{ Str::limit($product->name, 30) }}</h4>
                                    <div class="flex gap-2 mt-1">
                                        <span
                                            class="text-xsm font-semibold text-primary">${{ number_format($product->price, 2) }}</span>
                                        @if ($product->discount > 0)
                                            <span
                                                class="text-xsm line-through">${{ number_format($product->price + $product->discount, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center py-12 text-center">
                                <svg class="size-12 mb-3.5" viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M21.9844 10C21.9473 8.68893 21.8226 7.85305 21.4026 7.13974C20.8052 6.12523 19.7294 5.56066 17.5777 4.43152L15.5777 3.38197C13.8221 2.46066 12.9443 2 12 2C11.0557 2 10.1779 2.46066 8.42229 3.38197L6.42229 4.43152C4.27063 5.56066 3.19479 6.12523 2.5974 7.13974C2 8.15425 2 9.41667 2 11.9415V12.0585C2 14.5833 2 15.8458 2.5974 16.8603C3.19479 17.8748 4.27063 18.4393 6.42229 19.5685L8.42229 20.618C10.1779 21.5393 11.0557 22 12 22C12.9443 22 13.8221 21.5393 15.5777 20.618L17.5777 19.5685C19.7294 18.4393 20.8052 17.8748 21.4026 16.8603C21.8226 16.1469 21.9473 15.3111 21.9844 14"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                    <path
                                        d="M21 7.5L17 9.5M12 12L3 7.5M12 12V21.5M12 12C12 12 14.7426 10.6287 16.5 9.75C16.6953 9.65237 17 9.5 17 9.5M17 9.5V13M17 9.5L7.5 4.5"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                </svg>
                                <p>No products found</p>
                            </div>
                        @endforelse
                    @else
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m1.68-5.4a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <p>Start typing to search</p>
                        </div>
                    @endif
                </div>

                <!-- Mobile Loading Indicator -->
                <div wire:loading wire:target="search" class="p-4 text-center border-t">
                    <div class="flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Searching...
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
