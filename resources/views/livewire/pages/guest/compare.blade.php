<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\CompareService;
use App\Models\Product;

new #[Layout('layouts.guest')] class extends Component {
    public array $compareItems = [];
    public string $search = '';
    public $searchResults = [];

    protected $listeners = [
        'compare-updated' => '$refresh',
    ];

    public function mount()
    {
        $this->compareItems = app(CompareService::class)->toArray();
    }

    // Search products
    public function updatedSearch()
    {
        $this->searchResults = Product::where('name', 'like', "%{$this->search}%")
            ->limit(5)
            ->get()
            ->toArray();
    }

    // Add product to compare
    public function addToCompare($productId)
    {
        $product = Product::find($productId);
        if (!$product) {
            return;
        }

        $added = app(CompareService::class)->add($product);

        if (!$added) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'You can only compare up to 3 products.']);
            return;
        }

        $this->compareItems = app(CompareService::class)->toArray();
        $this->dispatch('compare-count-updated');
        $this->search = '';
        $this->searchResults = [];
    }

    public function remove($id)
    {
        app(CompareService::class)->remove($id);
        $this->compareItems = app(CompareService::class)->toArray();
        $this->dispatch('compare-count-updated');
    }

    public function clear()
    {
        app(CompareService::class)->clear();
        $this->compareItems = [];
        $this->dispatch('compare-count-updated');
    }
}; ?>

<main>
    <x-common.breadcrumb :title="'Compare'" :items="[['label' => 'Home', 'url' => route('home')], ['label' => 'Compare']]" />

    <div class="container mx-auto py-8">

        <!-- Search Products -->
        <div class="mb-6 max-w-lg mx-auto">
            <input type="text" wire:model.debounce.300ms="search" placeholder="Search product to compare..."
                class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">

            @if (!empty($searchResults))
                <div class="mt-2 bg-white border rounded shadow">
                    @foreach ($searchResults as $result)
                        <div class="px-4 py-2 hover:bg-gray-100 flex justify-between items-center">
                            <span>{{ $result['name'] }}</span>
                            <button wire:click="addToCompare({{ $result['id'] }})"
                                class="text-sm px-2 py-1 bg-primary text-white rounded hover:bg-primary-dark">
                                Add
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        @if (count($this->compareItems) > 0)
            <!-- Clear button -->
            <div class="flex justify-end mb-4">
                <button wire:click="clear" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                    Clear Compare List
                </button>
            </div>

            <!-- Comparison Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 text-sm">
                    <thead>
                        <tr>
                            <th class="p-4 border bg-gray-100 w-40 text-left">Attributes</th>
                            @foreach ($this->compareItems as $item)
                                <th class="p-4 border bg-gray-50 text-center">
                                    <div class="flex flex-col items-center">
                                        <img src="{{ asset($item['image'] ?? 'images/no-image.png') }}"
                                            alt="{{ $item['name'] }}" class="h-24 object-cover rounded mb-2">
                                        <span class="font-semibold">{{ $item['name'] }}</span>
                                        <button wire:click="remove({{ $item['product_id'] }})"
                                            class="mt-2 text-red-500 hover:text-red-700 text-xs">
                                            Remove
                                        </button>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-3 border font-medium bg-gray-50">Price</td>
                            @foreach ($this->compareItems as $item)
                                <td class="p-3 border text-center">
                                    {{ number_format($item['price'], 2) }} ৳
                                </td>
                            @endforeach
                        </tr>
                        <!-- Add more rows (category, stock, weight, dimensions, etc.) -->
                    </tbody>
                </table>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <p class="text-lg font-medium text-gray-500">Your compare list is empty.</p>
                <a href="{{ route('home') }}"
                    class="mt-4 inline-block px-6 py-2 bg-primary text-white rounded hover:bg-primary-dark">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
</main>
